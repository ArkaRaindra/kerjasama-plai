#!/usr/bin/env bash
# Renders every portal URL over real HTTP and asserts status, title, meta
# description, and absence of rendering errors.
# Usage: bash tests/http_smoke.sh http://127.0.0.1:8123
set -uo pipefail
BASE="${1:-http://127.0.0.1:8123}"
fail=0
checked=0

while read -r path; do
    [ -z "$path" ] && continue
    checked=$((checked + 1))
    body=$(mktemp)
    code=$(curl -sS -o "$body" -w '%{http_code}' "$BASE$path" 2>/dev/null)

    if [ "$code" != "200" ]; then
        echo "  - $path returned HTTP $code"
        fail=$((fail + 1))
        rm -f "$body"
        continue
    fi

    if ! grep -qE '<title>[^<]{10,}</title>' "$body"; then
        echo "  - $path has no usable <title>"
        fail=$((fail + 1))
    fi

    if ! grep -qE '<meta name="description"[[:space:]]+content="[^"]{25,}"' "$body"; then
        echo "  - $path has no usable meta description"
        fail=$((fail + 1))
    fi

    if grep -qiE 'lorem ipsum|coming soon|dokumen forthcoming|Undefined variable' "$body"; then
        echo "  - $path contains placeholder text or an undefined variable notice"
        fail=$((fail + 1))
    fi

    rm -f "$body"
done < <(php "$(dirname "$0")/portal_pages.php")

if [ "$checked" -eq 0 ]; then
    echo "No public URLs were generated"
    exit 1
fi
echo "urls checked: $checked"
if [ "$fail" -gt 0 ]; then
    echo "FAILURES: $fail"
    exit 1
fi
echo "all pages ok"
