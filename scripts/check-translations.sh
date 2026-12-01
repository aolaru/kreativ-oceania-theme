#!/usr/bin/env sh

set -eu

script_dir=$(dirname -- "$0")
cd "$script_dir/.."
root=$(pwd)
template="$root/languages/kreativ-core.pot"

for catalogue in "$root"/languages/kreativ-core-*.po; do
  [ -f "$catalogue" ] || continue

  locale=$(basename "$catalogue" .po)
  compiled="${catalogue%.po}.mo"

  msgcmp "$catalogue" "$template"
  msgfmt --check --output-file="$compiled" "$catalogue"
  printf 'Validated %s.\n' "$locale"
done
