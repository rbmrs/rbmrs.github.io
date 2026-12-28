# Tidemark Prints

WooCommerce demo shop. The business is fictional, the checkout is a test and nothing is ever charged. Not client work.

Write-up: https://rbmrs.dev/wordpress-shop

## Open the demo

[Launch in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/rbmrs/rbmrs.github.io/main/wordpress-demos/tidemark-prints/blueprint.json)

Add a print, use the code `DEMO10` and place an order. The address is filled in for you.

## What works

- **Products:** eight prints in three sizes, each with its own price and stock. One is on sale and one size is sold out.
- **Free shipping note:** a bar shows what is missing for free shipping and updates with the cart. Custom code in the plugin.
- **Shipping:** $6 flat, or free from $75.
- **Coupon:** `DEMO10` takes 10% off.
- **Checkout:** WooCommerce's block checkout with a test payment, up to the order confirmation.

## What's in this folder

- `theme/tidemark/`: child theme of Twenty Twenty-Five with block templates for the home, shop, category, product and checkout pages
- `plugin/tidemark-shop/`: creates the products, sizes, shipping, coupon and test payment, and adds the free shipping note
- `artwork.js`: draws the eight prints
- `blueprint.json`: Playground setup

## Credits

Artwork is original, drawn in code. Fonts: Beiruti and Ysabeau Office, SIL Open Font License 1.1.
