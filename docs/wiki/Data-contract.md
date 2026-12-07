# Data contract

```php
$catalog = apply_filters('taxmod_shop_catalog', null, ['language' => determine_locale()]);
```

Answered by Taxmod Sales (`TaxmodSales\WordPress\OfferService::shopCatalog()`). Another module may answer instead, e.g. a
test fixture. Read once per request by `TaxmodShop\WordPress\CatalogSource`.

## Shape

```php
[
  [
    'slug'       => 'atari-2600-cart-reader-2-0',   // required, made URL-safe by the shop; first one wins on duplicates
    'title'      => 'Atari 2600 Cart Reader 2.0',    // required
    'summary'    => '…',
    'post'       => 'https://…',                     // project post
    'image'      => 'https://…',
    'since'      => '2026-12-01',                    // newest first on the start page
    'categories' => ['Retro'],
    'facts'      => ['Versorgung' => '5 V'],         // technical data, label => value
    'makers'     => [[
      'name' => '…', 'website' => 'https://…', 'github' => 'https://…', 'forum' => '…',
      'donations' => [['kind' => 'Ko-fi', 'url' => 'https://…']],
    ]],
    'admin'      => [['label' => 'Material …', 'url' => 'https://…/wp-admin/…']],
    'variants'   => [[                               // required, at least one
      'id'        => 123,                            // required: the material id
      'title'     => 'Platine',                      // required
      'price'     => 4.90, 'postage' => 2.90, 'currency' => 'EUR',
      'available' => 3,
      'expected'  => '',                             // when it comes back
      'offers'    => [['channel' => 'eBay', 'url' => 'https://www.ebay.de/itm/…', 'quantity' => 3]],
      'costs'     => [['kind' => 'material', 'label' => 'Material', 'amount' => 1.20]],
    ]],
  ],
]
```

## Rules

- Anything malformed is left out silently: a product without slug, title or a valid variant; a variant without id or title;
  an offer without channel or address.
- Only `http(s)` addresses are taken (no `javascript:`, `data:` …).
- Texts are trimmed, non-breaking spaces included.
- A variant is buyable when `available > 0` and it has at least one offer.
- Cost kinds: `material`, `consumables`, `work`, `fees`; `packing` and `rest` are never shown as lines.
