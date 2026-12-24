#!/usr/bin/env bash
# Usage: stage-dist.sh <empty-folder>   Copies the files that ship (see .distignore) to <empty-folder>/my-pricing-table.
set -e
cd "$(dirname "$0")"
out="${1:?Give an output folder}/my-pricing-table"
[ ! -e "$out" ] || { echo "$out exists already" >&2; exit 1; }
mkdir -p "$out"
find . -mindepth 1 -maxdepth 1 ! -name '.*' ! -name '*.zip' -print0 | tar -cf - --exclude-from=.distignore --null -T - | tar -xf - -C "$out"
echo "$out: $(find "$out" -type f | wc -l) files"
