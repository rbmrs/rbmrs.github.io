# Halden Architects

Before and after of a WordPress speed job. The studio is fictional and the first version is slow on purpose. Not client work.

Write-up and results: https://rbmrs.dev/wordpress-speed

## What's in this folder

- `before/halden`, `after/halden`: the two themes. Same content, same design.
- `setup/seed.php`: creates 6 projects and 2,400 articles (`wp eval-file seed.php PHOTO_DIR`)
- `setup/vendor.sh`: copies Bootstrap 5.3.9, Font Awesome Free 6, Animate.css 4.1.1 and Slick 1.8.1 from npm, plus Fira Sans, into the slow theme. They are not stored here.
- `setup/advanced-cache.php`, `setup/after.htaccess`: page cache and browser cache rules for the fast version. The cache needs `WP_CACHE` set to true.
- `setup/measure.mjs`: runs Lighthouse several times on each address and keeps the median run
- `reports/`: the full Lighthouse reports behind the numbers in the write-up
- `static/`: static copy of the fast version

## Test setup

WordPress 7.2 on PHP 8.3 and Apache (official Docker image), MariaDB 11, OPcache on, both sites on one machine. Lighthouse 13.9.1, default phone settings and the desktop preset, five runs each.

## Credits

Photos come from the Twenty Twenty-Four theme (CC0), resized to 3600 × 2400 to stand in for camera files. Fira Sans, SIL Open Font License 1.1.
