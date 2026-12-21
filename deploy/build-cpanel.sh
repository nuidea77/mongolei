#!/usr/bin/env bash
# Builds two files for cPanel shared hosting (no SSH, no Composer, no Node on the server):
#
#   dist/mongolei-cpanel.zip   upload into public_html and Extract — that is all
#   dist/database.sql          import with phpMyAdmin (kept OUT of the zip on purpose)
#
#   deploy/build-cpanel.sh https://mongoleitour.com admin@mongoleitour.com
#
# The whole app sits in public_html next to index.php; .htaccess blocks every application
# folder, .env and other dotfiles, so only the public files (build/, assets/, storage/uploads/,
# favicon) and the Laravel routes can be reached.
#
# Needs locally: PHP 8.3+, Composer, Node/npm, a MySQL/MariaDB server you can create a
# throw-away database on (settings from .env: DB_HOST, DB_USERNAME, DB_PASSWORD), mysqldump, zip.
set -euo pipefail

APP_URL="${1:-https://mongoleitour.com}"
ADMIN_EMAIL="${2:-admin@mongoleitour.com}"
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
DIST="$ROOT/dist"
STAGE="$DIST/stage"
BUILD_DB="mongolei_cpanel_build"

envval() { grep -E "^$1=" "$ROOT/.env" | tail -1 | cut -d= -f2- | sed -e 's/^"//' -e 's/"$//'; }
DB_HOST="$(envval DB_HOST)"; DB_PORT="$(envval DB_PORT)"; DB_USER="$(envval DB_USERNAME)"; DB_PASS="$(envval DB_PASSWORD)"
MYSQL=(mysql -h "$DB_HOST" -P "${DB_PORT:-3306}" -u "$DB_USER" "-p$DB_PASS")

echo "==> 1/6 clean"
rm -rf "$STAGE" "$DIST/mongolei-cpanel.zip" "$DIST/database.sql" "$DIST/ADMIN-LOGIN.txt"
mkdir -p "$STAGE"

echo "==> 2/6 copy tracked source files"
( cd "$ROOT" && git ls-files -z . | tar --null -T - -cf - ) | tar -xf - -C "$STAGE"
rm -rf "$STAGE"/{tests,deploy,node_modules,.github,.htaccess} "$STAGE"/{phpunit.xml,AGENTS.md,CLAUDE.md,CHANGELOG.md,README.md,vite.config.js,package.json,package-lock.json,.editorconfig,.gitattributes,.gitignore,.npmrc,.styleci.yml,.env.example}

echo "==> 3/6 production dependencies and assets"
( cd "$STAGE" && composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction --no-progress --quiet )
find "$STAGE/vendor" -name .git -type d -prune -exec rm -rf {} +
rm -f "$STAGE/vendor/laravel/framework/bin/splitsh-lite"
( cd "$ROOT" && npm run build --silent )
rm -rf "$STAGE/public/build" && cp -r "$ROOT/public/build" "$STAGE/public/build"

echo "==> 4/6 database dump (schema + content + admin)"
ADMIN_PASSWORD="$(php -r 'echo bin2hex(random_bytes(9));')"
"${MYSQL[@]}" -e "DROP DATABASE IF EXISTS \`$BUILD_DB\`; CREATE DATABASE \`$BUILD_DB\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
( cd "$ROOT" && DB_DATABASE="$BUILD_DB" ADMIN_EMAIL="$ADMIN_EMAIL" ADMIN_PASSWORD="$ADMIN_PASSWORD" \
    php artisan migrate:fresh --seed --force --no-interaction >/dev/null )
mysqldump -h "$DB_HOST" -P "${DB_PORT:-3306}" -u "$DB_USER" "-p$DB_PASS" \
    --single-transaction --skip-lock-tables --no-tablespaces --skip-comments --default-character-set=utf8mb4 "$BUILD_DB" \
  | sed -e '/enable the sandbox mode/d' > "$DIST/database.sql"
"${MYSQL[@]}" -e "DROP DATABASE \`$BUILD_DB\`;"

echo "==> 5/6 one folder: app + public files side by side"
# public/* moves up next to the app; Laravel's storage/ also holds the public uploads/
cp -r "$STAGE/public/." "$STAGE/"
rm -rf "$STAGE/public" "$STAGE/hot"
rm -rf "$STAGE/storage/app/public"
mkdir -p "$STAGE/storage/uploads"
for d in storage/app/private storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache; do
  mkdir -p "$STAGE/$d"
done

cat > "$STAGE/index.php" <<'PHP'
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// the app lives in this same folder (public_html); .htaccess keeps its files off the web
$appPath = __DIR__;

if (file_exists($maintenance = $appPath.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $appPath.'/vendor/autoload.php';

/** @var Application $app */
$app = require_once $appPath.'/bootstrap/app.php';
$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
PHP

cat > "$STAGE/.htaccess" <<'HTA'
Options -Indexes

# never serve dotfiles (.env, .git, …), wherever they are
<FilesMatch "^\.">
    Require all denied
</FilesMatch>

<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews
    </IfModule>

    RewriteEngine On

    # the application's own files are never served — only the Laravel routes below
    RewriteRule (^|/)\.(?!well-known/) - [F,L]
    RewriteRule ^(app|bootstrap|config|database|lang|resources|routes|vendor)(/|$) - [F,L]
    RewriteRule ^storage/(?!uploads/) - [F,L]
    RewriteRule ^storage/?$ - [F,L]
    RewriteRule ^(artisan|composer\.(json|lock))$ - [F,L]

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Handle X-XSRF-Token Header
    RewriteCond %{HTTP:x-xsrf-token} .
    RewriteRule .* - [E=HTTP_X_XSRF_TOKEN:%{HTTP:X-XSRF-Token}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>

# without mod_rewrite nothing here is safe to serve
<IfModule !mod_rewrite.c>
    Require all denied
</IfModule>
HTA

# belt and braces: each application folder also denies the web by itself
for d in app bootstrap config database lang resources routes vendor; do
  printf 'Require all denied\n' > "$STAGE/$d/.htaccess"
done
printf 'Require all denied\n' > "$STAGE/storage/.htaccess"
printf 'Require all granted\nOptions -Indexes\n<FilesMatch "\\.(php|phtml|phar|pl|py|cgi|sh)$">\n    Require all denied\n</FilesMatch>\n' > "$STAGE/storage/uploads/.htaccess"

APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
cat > "$STAGE/.env" <<ENV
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

printf 'Admin login: %s/admin\nEmail:    %s\nPassword: %s\n\nChange the password after the first login (My account).\n' \
  "$APP_URL" "$ADMIN_EMAIL" "$ADMIN_PASSWORD" > "$DIST/ADMIN-LOGIN.txt"

echo "==> 6/6 zip"
( cd "$STAGE" && zip -qr -X "$DIST/mongolei-cpanel.zip" . )
rm -rf "$STAGE"
echo
echo "Done:"
echo "  $DIST/mongolei-cpanel.zip ($(du -h "$DIST/mongolei-cpanel.zip" | cut -f1))  → public_html, Extract"
echo "  $DIST/database.sql                → phpMyAdmin → Import"
echo "  Admin: $ADMIN_EMAIL / $ADMIN_PASSWORD   (also in $DIST/ADMIN-LOGIN.txt)"
