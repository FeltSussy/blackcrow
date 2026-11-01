#!/usr/bin/env bash

set -eu

BASE_DIR="/var/www/blackcrow"
SHA="$1"

RELEASE="$BASE_DIR/releases/$SHA"
TEMP="$BASE_DIR/releases/.$SHA-preparing"
ARCHIVE="$BASE_DIR/incoming/$SHA.tar.gz"

if [ ! -d "$RELEASE" ]; then
    rm -rf -- "$TEMP"
    mkdir "$TEMP"

    tar -xzf "$ARCHIVE" -C "$TEMP"

    ln -s "$BASE_DIR/shared/.env" "$TEMP/.env"
    ln -s "$BASE_DIR/shared/storage" "$TEMP/storage"
    ln -s "$BASE_DIR/shared/storage/app/public" "$TEMP/public/storage"

    mv "$TEMP" "$RELEASE"
fi

(
cd "$RELEASE"
php artisan migrate --force
)

rm -f "$BASE_DIR/.current-next"
ln -s "$RELEASE" "$BASE_DIR/.current-next"
mv -Tf "$BASE_DIR/.current-next" "$BASE_DIR/current"

rm -f "$ARCHIVE"

echo "Deployed: $SHA"
