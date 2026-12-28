#!/bin/bash
# Copies the libraries the slow version loads into its theme folder.
# They are not kept in this repository. Usage: vendor.sh THEME_DIR NODE_MODULES FIRA_SANS_DIR
set -e
T=$1; N=$2; F=$3
mkdir -p "$T"/vendor/{bootstrap,fontawesome,animate,slick} "$T/fonts"
cp "$N/bootstrap/dist/css/bootstrap.css" "$N/bootstrap/dist/js/bootstrap.bundle.js" "$T/vendor/bootstrap/"
cp -r "$N/@fortawesome/fontawesome-free/css" "$N/@fortawesome/fontawesome-free/webfonts" "$T/vendor/fontawesome/"
cp "$N/animate.css/animate.css" "$T/vendor/animate/"
cp -r "$N"/slick-carousel/slick/* "$T/vendor/slick/"
: > "$T/fonts/fonts.css"
for pair in "ExtraLight 200" "Light 300" "Regular 400" "Medium 500" "SemiBold 600" "Bold 700"; do
	set -- $pair
	cp "$F/FiraSans-$1.woff2" "$T/fonts/"
	echo "@font-face { font-family: \"Fira Sans\"; font-weight: $2; src: url(FiraSans-$1.woff2); }" >> "$T/fonts/fonts.css"
done
