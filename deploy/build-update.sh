#!/usr/bin/env bash
# Code update for a site installed from mongolei-cpanel.zip: extract it in public_html (overwrite).
# Leaves .env, vendor/ and storage/ (uploads, logs) alone. Database changes run from the admin:
# a yellow "Update database" banner appears when the new code needs them.
set -euo pipefail
cd "$(dirname "$0")/.."
npm run build >/dev/null
STAGE=$(mktemp -d); OUT=dist/mongolei-update.zip
mkdir -p dist "$STAGE/bootstrap"
for d in app config database lang resources routes; do git ls-files -z -co --exclude-standard "$d" | xargs -0 -I{} cp --parents {} "$STAGE/"; done
cp bootstrap/app.php bootstrap/providers.php "$STAGE/bootstrap/"
cp -r public/build "$STAGE/build"
rm -f "$OUT"; (cd "$STAGE" && zip -qr "$OLDPWD/$OUT" .)
rm -rf "$STAGE"
echo "$OUT ($(du -h "$OUT" | cut -f1)) → public_html, Extract, overwrite. Then admin → Update database if asked."
