# Kreativ Core Release Testing

Run the automated baseline before every release:

```sh
find . -path './.git' -prune -o -name '*.php' -print0 | xargs -0 -n1 php -l
php scripts/validate-theme.php
scripts/check-translations.sh
```

Run Theme Check against a clean WordPress installation before packaging a release.

## Visual regression matrix

Check each route at 1440px and 390px wide, in light and dark mode when the switch is enabled:

- Homepage and posts index, including featured images, no-image cards, long titles, pagination, and archive sorting.
- Single post, page, wide page, search results, 404 page, and comments.
- Every Kreativ block pattern in the editor and on the front end.
- Multilingual, right-to-left, long-word, keyboard-only, and reduced-motion content.
- WooCommerce shop, product, cart, checkout, account, sale, out-of-stock, variable, physical, and downloadable products.

## Acceptance criteria

- No PHP notices or browser console errors.
- Keyboard focus remains visible and follows the page order.
- Header navigation, submenu controls, search, dark mode, and checkout are usable without a pointer.
- Representative home, article, shop, and product pages achieve Lighthouse accessibility and performance scores of at least 90.
- Theme version, readme stable tag, changelog, translation template, and release ZIP agree.
