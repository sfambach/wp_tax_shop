# Taxmod Shop («Shop»)

The public shop window of [Stefan's WebBlog](https://www.fambach.net) on top of the
[Taxonomy Modeller](https://github.com/sfambach/wp-taxonomy-modeler) and
[Taxmod Sales](https://github.com/sfambach/wp_tax_log_sales) — stage 1 of the shop concept: own product pages, buying happens
at the channel (eBay today).

Only what the shop alone needs lives here (Stefan, 2026-12-06): the public pages, search, the handover page and, next, the
«notify me» list. Products, variants, prices, stock, reservations and offers stay in the model, Taxmod Stock and Taxmod Sales.
Switching this plugin off leaves all of them untouched.

## Pages

| Address | What |
|---|---|
| `/shop/` | Start page: what can be bought, newest first; search (`?q=`) over title, summary, technical data, variants, makers; category filter (`?kategorie=`). Sold out is not advertised. |
| `/shop/<product>/` | Product page: variants with price, postage, pieces available, the honest cost breakdown (packing never on its own), the maker notice before the buy button, «Kaufen bei eBay» per offer, «Merken für Mehrfachkauf», technical data, original design with the maker's donation links, own support links. Sold out stays reachable: «Derzeit nicht verfügbar». Signed-in staff see admin jumps (material, offer, post editor). |
| `/shop/uebergabe/?w=11:2,15:1` | Handover for several pieces: the remembered variants (kept in the browser only) grouped by channel, each with its «Kaufen bei …» link; a cart at eBay cannot be filled from outside. Not indexed, not cached. |

The pages are drawn inside the site's theme (classic: `get_header()`/`get_footer()`; block themes: their template parts). Looks:
`assets/shop.css` only. Texts: text domain `taxmod-shop`, German source; English through TranslatePress.

## Data contract

The shop reads its catalogue once per request from the filter `taxmod_shop_catalog` (`apply_filters('taxmod_shop_catalog', null,
['language' => …])`), answered by Taxmod Sales from the listed offers. Without an answer the shop is empty — it never shows
made-up products. Anything malformed is left out; only `http(s)` addresses are taken.

```php
[
  [
    'slug' => 'atari-2600-cart-reader-2-0', 'title' => '…', 'summary' => '…', 'post' => 'https://…', 'image' => 'https://…',
    'since' => 'Y-m-d', 'categories' => ['…'], 'facts' => ['Label' => 'Value'],
    'makers' => [['name' => '…', 'website' => 'https://…', 'github' => 'https://…', 'forum' => '…',
                  'donations' => [['kind' => 'Ko-fi', 'url' => 'https://…']]]],
    'admin' => [['label' => '…', 'url' => 'https://…/wp-admin/…']],
    'variants' => [[
      'id' => 123 /* material */, 'title' => '…', 'price' => 4.90, 'postage' => 2.90, 'currency' => 'EUR', 'available' => 3,
      'expected' => '' /* when it comes back */, 'offers' => [['channel' => 'eBay', 'url' => 'https://www.ebay.de/itm/…', 'quantity' => 3]],
      'costs' => [['kind' => 'material|consumables|work|fees', 'label' => '…', 'amount' => 1.20]],
    ]],
  ],
]
```

A cost line of kind `packing` is never shown on its own; the rest of the price («Arbeit, Test, Gebühren und Rest») takes it.

## Settings

- `taxmod_shop_donations` (option): own support links, `[['kind' => 'GitHub Sponsors', 'url' => 'https://…'], …]`; none → no box.

## Next

- «Benachrichtige mich» for sold-out products: double opt-in, address encrypted (D-1514), deleted after the notice or a deadline.
- Blog posts link to their product page (replaces the Usefull Blocks shop notice of stage 0).
- Stage 2: own PayPal checkout.

## Development

`composer install`, then `vendor/bin/phpunit` (core suite, no WordPress). Release: Actions → «Build and Package Plugin» with
the tag; the WP GitHub Updater installs it.

## License

PolyForm Noncommercial 1.0.0 — see [LICENSE.md](LICENSE.md). Commercial use needs Stefan's prior written consent.

## Authors

- **Stefan Fambach** (SteFam) – idea and concept, review and testing – https://www.fambach.net
- **Claude** (Anthropic AI) – implementation, via Claude Code

## AI disclosure

This project is built with AI assistance. Stefan Fambach had the idea, wrote the concept and reviews and tests every change; the implementation (code and documentation) is written largely by Claude (Anthropic) via Claude Code.
