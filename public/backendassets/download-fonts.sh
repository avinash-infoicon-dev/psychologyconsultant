#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "$0")" && pwd)"
mkdir -p "$ROOT/css/fonts" "$ROOT/css/files"

echo "Downloading Bootstrap Icons fonts..."
curl -fsSL -o "$ROOT/css/fonts/bootstrap-icons.woff2" \
  "https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/fonts/bootstrap-icons.woff2"
curl -fsSL -o "$ROOT/css/fonts/bootstrap-icons.woff" \
  "https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/fonts/bootstrap-icons.woff"

echo "Downloading Source Sans 3 fonts..."
BASE="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/files"
for f in \
  source-sans-3-latin-400-normal.woff2 \
  source-sans-3-latin-400-normal.woff \
  source-sans-3-latin-ext-400-normal.woff2 \
  source-sans-3-latin-ext-400-normal.woff \
  source-sans-3-cyrillic-400-normal.woff2 \
  source-sans-3-cyrillic-400-normal.woff \
  source-sans-3-cyrillic-ext-400-normal.woff2 \
  source-sans-3-cyrillic-ext-400-normal.woff \
  source-sans-3-greek-400-normal.woff2 \
  source-sans-3-greek-400-normal.woff \
  source-sans-3-greek-ext-400-normal.woff2 \
  source-sans-3-greek-ext-400-normal.woff \
  source-sans-3-vietnamese-400-normal.woff2 \
  source-sans-3-vietnamese-400-normal.woff
do
  curl -fsSL -o "$ROOT/css/files/$f" "$BASE/$f"
done

echo "Done. Fonts are in:"
echo "  $ROOT/css/fonts/"
echo "  $ROOT/css/files/"
