# Shop pages

All pages are drawn inside the site's theme (classic themes: header and footer of the theme; block themes: their template
parts). Looks come from `assets/shop.css` only. Texts are German in the code; English comes through TranslatePress.

## Start page `/shop/`

- Everything that can be bought right now, newest first, as cards (picture, title, «ab» lowest price).
- Search field `?q=` — all words must match; searched are title, summary, technical data, variant names and makers.
- Category filter `?kategorie=` — shown only when products carry categories.
- Sold out is **not advertised**: it disappears from the start page and the search.

## Product page `/shop/<product>/`

From top to bottom:

1. Breadcrumb back to the shop; for signed-in staff a dashed bar with **admin jumps** (material and stock in the logistics
   module, the offer in Sales, the post editor).
2. Title, picture, summary, link to the project post («Anleitung, Schaltplan und Quellen»).
3. One box per **variant** (bare board, kit, built and tested …):
   - price and postage
   - «So setzt sich der Preis zusammen» — the [cost breakdown](Where-the-data-comes-from#costs)
   - pieces available
   - the **maker notice** directly before the buy button: maker project, not a finished product, may contain faults, help
     yes, no basics course
   - «Kaufen bei eBay» (one button per channel the variant is listed on; opens in a new tab)
   - «Merken für Mehrfachkauf»
   - sold out: «Derzeit nicht verfügbar» (plus when it comes back, if known)
4. Technical data from the field catalogue (table with caption).
5. **Original design**: maker name, website, GitHub, forum name, and «Wenn ihr wollt, spendet dem Erfinder etwas» with the
   maker's donation links.
6. «Blog unterstützen» with the own donation links (only when set, see [[Settings]]).

A product that is sold out stays reachable by its address. An unknown address answers 404.

## Handover page `/shop/uebergabe/`

A cart at eBay cannot be filled from outside, so buying several pieces works like this:

1. The visitor clicks «Merken für Mehrfachkauf» on the variants (each click adds a piece). The list is kept **in the browser
   only** (localStorage), nothing is sent to the site until the handover page is opened.
2. The button «Gemerkt (n)» at the top opens the handover page.
3. The page lists the variants grouped by channel («Bei eBay»), each with pieces (capped at what is available) and its
   «Kaufen bei …» button. The visitor puts them into the channel's cart there; combined shipping applies.
4. «Entfernen» drops a line. Variants that are gone meanwhile are listed under «Nicht mehr verfügbar».

The handover page is not indexed and not cached.
