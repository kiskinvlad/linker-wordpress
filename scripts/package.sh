#!/usr/bin/env bash
# Builds dist/kitlet-<version>.zip from the committed kitlet/ folder, ready for wordpress.org.
# Only committed files go in, so commit first. The zip's top folder is kitlet/, as wordpress.org
# requires. Listing images (.wordpress-org/) are uploaded to SVN assets/ separately.
set -euo pipefail
cd "$(dirname "$0")/.."

version="$(sed -n 's/^ \* Version: *//p' kitlet/kitlet.php | tr -d '\r')"
stable="$(sed -n 's/^Stable tag: *//p' kitlet/readme.txt | tr -d '\r')"
constant="$(sed -n "s/^define( 'KITLET_VERSION', '\(.*\)' );/\1/p" kitlet/kitlet.php | tr -d '\r')"
if [ "$version" != "$stable" ] || [ "$version" != "$constant" ]; then
  echo "Version mismatch: header $version, Stable tag $stable, KITLET_VERSION $constant" >&2
  exit 1
fi
if ! git diff --quiet HEAD -- kitlet; then
  echo "kitlet/ has uncommitted changes; commit them first." >&2
  exit 1
fi

mkdir -p dist
out="dist/kitlet-$version.zip"
git archive --format=zip --prefix=kitlet/ -o "$out" HEAD:kitlet
echo "$out"
