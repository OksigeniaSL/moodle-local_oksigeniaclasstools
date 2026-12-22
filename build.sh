#!/bin/bash
# Builds an installable zip in dist/ (folder «tekoclasstools», as Moodle expects for local plugins).
set -euo pipefail
HERE=$(cd "$(dirname "$0")" && pwd)
RELEASE=$(sed -n "s/^\$plugin->release *= *'\([^']*\)'.*/\1/p" "$HERE/version.php")
TMP=$(mktemp -d); trap 'rm -rf "$TMP"' EXIT
# The reserve for browsers without container queries, in step with the sheet.
python3 "$HERE/tools/cq_reserve.py" --check
# The board's texts outside Moodle (English), always in step with the language pack.
python3 "$HERE/tools/strings.py" en "$HERE/app/strings.js" >/dev/null
mkdir "$TMP/tekoclasstools"
(cd "$HERE" && git ls-files --cached --others --exclude-standard 2>/dev/null || find . -type f -not -path './.git/*' -not -path './dist/*' | sed 's|^\./||') \
    | grep -v -E '^(build\.sh|\.gitattributes|\.gitignore|\.gitleaks\.toml|\.gitleaksignore|\.github/|\.githooks/|dist/|docs/|provenance/|tools/)' | while read -r f; do
        mkdir -p "$TMP/tekoclasstools/$(dirname "$f")"; cp "$HERE/$f" "$TMP/tekoclasstools/$f"; done
mkdir -p "$HERE/dist"
ZIP="$HERE/dist/local_tekoclasstools-$RELEASE.zip"
rm -f "$ZIP"; (cd "$TMP" && zip -qr "$ZIP" tekoclasstools)
echo "$ZIP ($(du -h "$ZIP" | cut -f1))"
