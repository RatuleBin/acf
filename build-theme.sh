#!/bin/sh
set -eu

root=$(CDPATH= cd -- "$(dirname -- "$0")" && pwd)
tmp=$(mktemp -d)
trap 'rm -rf "$tmp"' EXIT HUP INT TERM

mkdir -p "$tmp/echo-bay-construction"
cp -R "$root/echo-bay-theme/." "$tmp/echo-bay-construction/"
rm -f "$root/echo-bay-construction.zip"
(cd "$tmp" && zip -qr "$root/echo-bay-construction.zip" echo-bay-construction)
