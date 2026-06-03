#!/usr/bin/env bash
set -euo pipefail

PLUGIN_SLUG="woo-review-center"
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
DIST_DIR="$SCRIPT_DIR/dist"
ZIP_FILE="$DIST_DIR/$PLUGIN_SLUG.zip"
TMP_DIR="$(mktemp -d)"
PACKAGE_DIR="$TMP_DIR/$PLUGIN_SLUG"

cleanup() {
  rm -rf "$TMP_DIR"
}
trap cleanup EXIT

mkdir -p "$DIST_DIR" "$PACKAGE_DIR"

for path in \
  "woo-review-center.php" \
  "assets" \
  "src" \
  "views" \
  "languages" \
  "readme.txt" \
  "README.md"; do
  if [ -e "$SCRIPT_DIR/$path" ]; then
    cp -R "$SCRIPT_DIR/$path" "$PACKAGE_DIR/"
  fi
done

rm -f "$ZIP_FILE"

(
  cd "$TMP_DIR"
  zip -qr "$ZIP_FILE" "$PLUGIN_SLUG"
)

echo "Created $ZIP_FILE"
