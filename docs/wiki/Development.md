# Development

## Layout

| Folder | What |
|---|---|
| `src/Core/` | Plain PHP, no WordPress: `Catalog` (reads the provided arrays, search, filter), `Product`, `Variant`, `CostBreakdown`, `Handover`, `Money` … |
| `src/WordPress/` | `Plugin` (boot), `Routes` (addresses), `CatalogSource` (the one place that asks the filter) |
| `src/WordPress/Front/` | `Router` (answers `/shop/…`), `Pages` (escaped HTML, returned, never echoed) |
| `templates/shop.php` | the page inside the theme |
| `assets/` | `shop.css` (all looks), `shop.js` (remember / handover) |

## Tests

```sh
composer install
vendor/bin/phpunit
```

## Design rules

The Taxmod design guide applies (`wp-taxonomy-modeler/docs/gestaltung-und-architektur.md`). Public pages in
`src/WordPress/Front/` are not admin screens: the admin-only rules G2, G20, G22, G24, G26 do not count there (rule S20);
escaping, no `style=` (G7) and no SQL still do. Check with

```sh
php ../wp-taxonomy-modeler/scripts/dev/design-guard.php ../wp_tax_shop
```

## Release

GitHub Actions › «Build and Package Plugin» › Run workflow with the tag (e.g. `v0.1.0`). It runs the tests, packs `vendor/`
onto the branch `release`, creates the release with the ZIP and tells the site to look for updates. Live only after Prüftor
and e2e on Earth.
