#!/bin/sh
# Regenerates the theme's design system from the React storefront styles.
#
# The WordPress theme must look exactly like the React storefront, so its design
# system is not maintained twice: the five stylesheets in web/src/styles are the
# single source of truth and are concatenated (in the same order main.tsx imports
# them) into wordpress/netelec-theme/assets/css/theme-2026.css.
#
# Only two things are rewritten: the font URLs (the theme ships the woff2 files
# in assets/fonts) and nothing else.
#
# Run from the repository root:  sh scripts/build-theme-css.sh
set -eu

ROOT=$(cd "$(dirname "$0")/.." && pwd)
SRC="$ROOT/web/src/styles"
OUT="$ROOT/wordpress/netelec-theme/assets/css/theme-2026.css"

{
  printf '/* ==========================================================================\n'
  printf '   NETELEC — storefront design system (generated, do not edit)\n'
  printf '   Source: web/src/styles/{tokens,base,ui,layout,pages}.css\n'
  printf '   Regenerate: sh scripts/build-theme-css.sh\n'
  printf '   ========================================================================== */\n\n'
  for file in tokens base ui layout pages; do
    printf '/* ---- %s.css ---- */\n' "$file"
    sed "s#url('/fonts/#url('../fonts/#g" "$SRC/$file.css"
    printf '\n'
  done
} > "$OUT"

printf 'wrote %s (%s lines)\n' "${OUT#"$ROOT"/}" "$(wc -l < "$OUT")"
