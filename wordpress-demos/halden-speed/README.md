# Halden Architects

Before and after of a WordPress speed job. The studio is fictional and the first version is slow on purpose. Not client work.

Write-up and results: https://rbmrs.dev/wordpress-speed

## Results

| Phone, slow 4G | Before | After |
| --- | --- | --- |
| Lighthouse performance score | 62 | 100 |
| Largest Contentful Paint | 12.1 s | 1.6 s |
| First Contentful Paint | 2.1 s | 0.6 s |
| Cumulative Layout Shift | 0.199 | 0.001 |
| Downloaded | 3.3 MB | 0.23 MB |
| Requests | 30 | 13 |

On desktop the score went from 91 to 100 and LCP from 2.0 s to 0.5 s.

![Both versions from 2 to 16 seconds after opening, slowed to slow 4G](loading.webp)

A live site also depends on its host and the visitor's connection, so expect different numbers there.

## What I changed

1. **Photos, 2.2 MB to 0.16 MB.** The theme sent the 2560px copy to every phone. WordPress now makes WebP copies, the browser picks the right size, the first photo loads first and the rest wait.
2. **Libraries removed.** Bootstrap, jQuery, Slick, Animate.css and Font Awesome served one carousel and three icons. Now it is a few lines of CSS, a tiny script and inline SVG.
3. **Fonts, 955 KB to 55 KB.** Five full weights and an icon font became three weights cut to Latin characters. Text shows in a fallback font right away.
4. **Database.** The home page loaded all 2,400 articles to count them per project. One counting query does it now, and the result is saved until an article changes.
5. **Page cache.** The server took about 110 ms before, about 24 ms after without the cache, and 1 to 3 ms with it.
6. **Layout shift.** Photos now have a width and height, so the page no longer jumps.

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
