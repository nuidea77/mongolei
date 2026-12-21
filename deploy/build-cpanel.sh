#!/usr/bin/env bash
# Builds dist/mongolei-cpanel.zip: a ready-to-upload package for cPanel shared hosting
# (no SSH, no Composer, no Node needed on the server).
#
#   deploy/build-cpanel.sh https://mongoleitour.com admin@mongoleitour.com
#
# Needs locally: PHP 8.3+, Composer, Node/npm, a MySQL/MariaDB server you can create a
# throw-away database on (settings from .env: DB_HOST, DB_USERNAME, DB_PASSWORD), mysqldump, zip.
set -euo pipefail

APP_URL="${1:-https://mongoleitour.com}"
ADMIN_EMAIL="${2:-admin@mongoleitour.com}"
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
DIST="$ROOT/dist"
STAGE="$DIST/stage"
APP_DIR="mongolei"          # goes next to public_html, outside the web root
BUILD_DB="mongolei_cpanel_build"

envval() { grep -E "^$1=" "$ROOT/.env" | tail -1 | cut -d= -f2- | sed -e 's/^"//' -e 's/"$//'; }
DB_HOST="$(envval DB_HOST)"; DB_PORT="$(envval DB_PORT)"; DB_USER="$(envval DB_USERNAME)"; DB_PASS="$(envval DB_PASSWORD)"
MYSQL=(mysql -h "$DB_HOST" -P "${DB_PORT:-3306}" -u "$DB_USER" "-p$DB_PASS")

echo "==> 1/6 clean"
rm -rf "$STAGE" "$DIST/mongolei-cpanel.zip"
mkdir -p "$STAGE/$APP_DIR" "$STAGE/public_html"

echo "==> 2/6 copy tracked source files"
( cd "$ROOT" && git ls-files -z . | tar --null -T - -cf - ) | tar -xf - -C "$STAGE/$APP_DIR"
rm -rf "$STAGE/$APP_DIR"/{tests,deploy,node_modules,.github,.htaccess} "$STAGE/$APP_DIR"/{phpunit.xml,AGENTS.md,CLAUDE.md,CHANGELOG.md,vite.config.js,package.json,package-lock.json,.editorconfig,.gitattributes}

echo "==> 3/6 production dependencies and assets"
( cd "$STAGE/$APP_DIR" && composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction --no-progress --quiet )
# no git history or binaries in the upload
find "$STAGE/$APP_DIR/vendor" -name .git -type d -prune -exec rm -rf {} +
rm -f "$STAGE/$APP_DIR/vendor/laravel/framework/bin/splitsh-lite"
( cd "$ROOT" && npm run build --silent )
rm -rf "$STAGE/$APP_DIR/public/build" && cp -r "$ROOT/public/build" "$STAGE/$APP_DIR/public/build"

echo "==> 4/6 database dump (schema + content + admin)"
ADMIN_PASSWORD="$(php -r 'echo bin2hex(random_bytes(9));')"
"${MYSQL[@]}" -e "DROP DATABASE IF EXISTS \`$BUILD_DB\`; CREATE DATABASE \`$BUILD_DB\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
( cd "$ROOT" && DB_DATABASE="$BUILD_DB" ADMIN_EMAIL="$ADMIN_EMAIL" ADMIN_PASSWORD="$ADMIN_PASSWORD" \
    php artisan migrate:fresh --seed --force --no-interaction >/dev/null )
mysqldump -h "$DB_HOST" -P "${DB_PORT:-3306}" -u "$DB_USER" "-p$DB_PASS" \
    --single-transaction --skip-lock-tables --no-tablespaces --skip-comments --default-character-set=utf8mb4 "$BUILD_DB" \
  | sed -e '/enable the sandbox mode/d' > "$STAGE/database.sql"
"${MYSQL[@]}" -e "DROP DATABASE \`$BUILD_DB\`;"

echo "==> 5/6 web root, .env and folders"
# the public folder becomes public_html; index.php points to ../mongolei
cp -r "$STAGE/$APP_DIR/public/." "$STAGE/public_html/"
rm -rf "$STAGE/$APP_DIR/public" "$STAGE/public_html/storage" "$STAGE/public_html/hot"
mkdir -p "$STAGE/public_html/storage/uploads"
cat > "$STAGE/public_html/index.php" <<PHP
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// the application lives one folder up, outside the web root (best), or — on hosts where
// File Manager only reaches public_html — inside it, locked by its own .htaccess
\$appPath = is_dir(__DIR__.'/../$APP_DIR') ? __DIR__.'/../$APP_DIR' : __DIR__.'/$APP_DIR';

if (file_exists(\$maintenance = \$appPath.'/storage/framework/maintenance.php')) {
    require \$maintenance;
}

require \$appPath.'/vendor/autoload.php';

/** @var Application \$app */
\$app = require_once \$appPath.'/bootstrap/app.php';
\$app->usePublicPath(__DIR__);

\$app->handleRequest(Request::capture());
PHP
APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
cat > "$STAGE/$APP_DIR/.env" <<ENV
APP_NAME="Mongolei Tour"
APP_ENV=production
APP_KEY=$APP_KEY
APP_DEBUG=false
APP_URL=$APP_URL

APP_LOCALE=en
APP_FALLBACK_LOCALE=en

LOG_CHANNEL=single
LOG_LEVEL=error

# ↓↓↓ fill these in with the database you create in cPanel → MySQL® Databases
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=CPANELUSER_mongolei
DB_USERNAME=CPANELUSER_mongolei
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=local
MAIL_MAILER=log
ENV
# if the app folder ever ends up inside the web root, nothing in it may be served
printf 'Require all denied\n' > "$STAGE/$APP_DIR/.htaccess"
# Laravel's runtime folders must exist and be writable
for d in storage/app/private storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache; do
  mkdir -p "$STAGE/$APP_DIR/$d"
done
cp "$ROOT/deploy/README-cPanel.md" "$STAGE/README-cPanel.md"
printf 'Admin login: %s/admin\nEmail:    %s\nPassword: %s\n\nChange the password after the first login (My account).\n' \
  "$APP_URL" "$ADMIN_EMAIL" "$ADMIN_PASSWORD" > "$STAGE/ADMIN-LOGIN.txt"

echo "==> 6/6 zip"
( cd "$STAGE" && zip -qr -X "$DIST/mongolei-cpanel.zip" . )
rm -rf "$STAGE"
echo
echo "Done: $DIST/mongolei-cpanel.zip ($(du -h "$DIST/mongolei-cpanel.zip" | cut -f1))"
echo "Admin: $ADMIN_EMAIL / $ADMIN_PASSWORD   (also in ADMIN-LOGIN.txt inside the zip)"
