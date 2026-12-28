# Fernhill Nursery

Before and after repair of a WordPress layout that breaks on phones and tablets. The business is fictional and the first version is broken on purpose. Not client work.

Page with both versions side by side: https://rbmrs.dev/wordpress-mobile-fix

## What was wrong and what I changed

1. **Menu never collapsed.** The header had `min-width: 1180px` and the menu was set to stay open. It now folds at 1000px, just before the links stop fitting.
2. **Headline cut off.** The text box was 660px wide and pinned inside a banner of fixed height. It goes back into the page flow on small screens, and the type scales with `clamp()`.
3. **Cards pushed the page sideways.** Four cards in a row that could not wrap became a grid: four across, then two.
4. **Text covered the workshop photo.** A negative margin made for desktop now applies on wide screens only.
5. **Hours and form ran off the screen.** They stack now. Form fields went from 13px to 16px, because iPhones zoom in on smaller ones.
6. **Floating notice covered the content.** On phones and tablets it is now a strip under the header.

## How I checked it

Page width and how many headings, paragraphs, table cells, links and fields ran past the right edge, in Chromium. Not tested on physical phones.

| Screen | Page width before | Cut off before | Page width after | Cut off after |
| --- | --- | --- | --- | --- |
| 390px | 1212px | 34 of 52 | 390px | 0 |
| 768px | 1212px | 16 of 52 | 768px | 0 |
| 820px | 1212px | 15 of 52 | 820px | 0 |
| 1024px | 1212px | 8 of 52 | 1024px | 0 |
| 1440px | 1440px | 0 | 1440px | 0 |

At 360, 430, 600 and 1280px nothing is cut off after the repair either.

## Open it in WordPress

[Launch in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/rbmrs/rbmrs.github.io/main/wordpress-demos/fernhill-nursery/blueprint.json)

- `/?compare=1` shows both versions next to each other
- `/?view=before` is the broken layout, `/?view=after` the repaired one

## What's in this folder

- `theme/fernhill-nursery/`: child theme of Twenty Twenty-Five. `assets/css/layout-before.css` and `layout-after.css` are the only stylesheets that differ.
- `static/`: static export of both views, used by the write-up
- `blueprint.json`: Playground setup

## Credits

Photos come from the Twenty Twenty-Five theme (CC0). Fonts: Manrope and Platypi, SIL Open Font License 1.1.
