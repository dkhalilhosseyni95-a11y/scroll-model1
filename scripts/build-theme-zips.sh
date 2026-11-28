#!/bin/sh
# Builds the installable WordPress ZIPs into dist/.
#
#   dist/netelec-theme.zip          → netelec/            (the theme)
#   dist/netelec-shop-importer.zip  → netelec-shop-importer/ (demo catalogue importer)
#
# The theme folder inside the ZIP must be named "netelec": that is the theme slug
# WordPress derives from style.css and the one the importer expects.
#
# Run from the repository root:  sh scripts/build-theme-zips.sh
set -eu

ROOT=$(cd "$(dirname "$0")/.." && pwd)
DIST="$ROOT/dist"
THEME="$ROOT/wordpress/netelec-theme"
IMPORTER="$ROOT/wordpress/netelec-shop-importer"

rm -rf "$DIST"
mkdir -p "$DIST"

python3 - "$DIST" "$THEME" "$IMPORTER" <<'PY'
import os
import sys
import zipfile

dist, theme, importer = sys.argv[1:4]
SKIP_DIRS = {'.git', '__MACOSX', 'node_modules'}
SKIP_FILES = {'.DS_Store', 'Thumbs.db', 'debug.log'}


def build(source, folder, target):
    path = os.path.join(dist, target)
    count = 0
    with zipfile.ZipFile(path, 'w', zipfile.ZIP_DEFLATED) as zf:
        for root, dirs, files in os.walk(source):
            dirs[:] = sorted(d for d in dirs if d not in SKIP_DIRS)
            for name in sorted(files):
                if name in SKIP_FILES or name.endswith('.log'):
                    continue
                full = os.path.join(root, name)
                rel = os.path.relpath(full, source)
                zf.write(full, os.path.join(folder, rel))
                count += 1
    print(f'{target}: {count} files, {os.path.getsize(path) / 1048576:.1f} MB')


build(theme, 'netelec', 'netelec-theme.zip')
build(importer, 'netelec-shop-importer', 'netelec-shop-importer.zip')
PY
