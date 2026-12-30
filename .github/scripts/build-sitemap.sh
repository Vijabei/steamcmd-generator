#!/usr/bin/env bash
# Writes the sitemap to standard output.
#
#   build-sitemap.sh https://example.com > sitemap.xml
#
# Every page in pages/ is listed except redirects, so a new page cannot be forgotten. <lastmod>
# is the day a page's own content last changed on this branch. --first-parent
# makes that the day of the merge, not the day a text was drafted. The shared
# header and footer do not count: they would give every page the same date.
#
# Needs the full history (fetch-depth: 0 in GitHub Actions).
set -euo pipefail

base="${1:?usage: build-sitemap.sh <base url>}"
base="${base%/}"
cd "$(dirname "$0")/../.."

if [ "$(git rev-parse --is-shallow-repository)" = "true" ]; then
    echo "The history is incomplete, the dates would be wrong." >&2
    exit 1
fi

# entry <path in the address> <files the content comes from...>
entry() {
    local path="$1" day
    shift
    day=$(git log -1 --first-parent --format=%cs -- "$@")
    if [ -z "$day" ]; then
        echo "No date for /$path" >&2
        exit 1
    fi
    printf '    <url>\n        <loc>%s/%s</loc>\n        <lastmod>%s</lastmod>\n    </url>\n' \
        "$base" "$path" "$day"
}

echo '<?xml version="1.0" encoding="UTF-8"?>'
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
entry "" index.php includes/content/release.php
for page in pages/*.php; do
    case "$page" in
        pages/setup-guide.php) ;;  # only a redirect to the guide
        pages/guide.php) entry "$page" "$page" includes/guide-cards ;;
        pages/faq.php)   entry "$page" "$page" includes/faq ;;
        *)               entry "$page" "$page" ;;
    esac
done
echo '</urlset>'
