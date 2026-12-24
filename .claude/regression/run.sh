#!/usr/bin/env bash
# Usage: run.sh <output-dir> [baseline-dir]   Renders, takes screenshots, and compares with an earlier run.
set -e
here="$(cd "$(dirname "$0")" && pwd)"; out="$1"
php="$(ls -d "$APPDATA"/Local/lightning-services/php-*/bin/win64/php.exe | tail -1)"
site="${LOCAL_SITE_ID:-_wIVAn_es}"
mkdir -p "$out"
XDEBUG_MODE=off "$php" -c "$APPDATA/Local/run/$site/conf/php/php.ini" "$here/render.php" "$out" 2>&1 | grep -v imagick
node "$here/browser.cjs" "$out" 2>&1 | grep -v baseline-browser-mapping
if [ -n "$2" ]; then
	echo "--- compared with $2 ---"
	diff -rq "$2/fragments" "$out/fragments" && echo "saved-content HTML: identical" || fail=1
	[ ! -f "$2/php-notices.json" ] || { diff -q "$2/php-notices.json" "$out/php-notices.json" && echo "PHP notices: identical" || fail=1; }
	python "$here/compare.py" "$2" "$out" || fail=1
	exit "${fail:-0}"
fi
