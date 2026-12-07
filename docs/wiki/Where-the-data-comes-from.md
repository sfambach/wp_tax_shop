# Where the data comes from

The shop keeps no data of its own. Taxmod Sales answers the filter `taxmod_shop_catalog` from the offers
(Logistik › Warenausgang › Angebote).

## What is shown

| Shop | Comes from |
|---|---|
| Product | the **revision** the offered material was built from (fields `assembled_revision` / `bare_board_revision`); without a revision the material itself |
| Product title | «Project Revision» from the chain revision → board → project (D-1690) |
| Summary, project post | the first **published** post of the revision, board or project, and its excerpt |
| Picture | the material's title picture, else its first picture |
| Variant | the offered **material** (one variant per material) |
| Price, postage | the offer |
| Pieces available | the offer's quantity (the contingent reserved for the channel, Shop S1) |
| Buy button | every offer of the material that is **listed** at its channel, with the channel's listing address |
| Admin jumps | material (stock tab in the logistics module) and each offer in Sales |

Only **listed** offers appear. A draft or a prepared offer is not in the shop; ending an offer at eBay takes it out.

The answer is kept for ten minutes and forgotten on every change of an offer in Sales.

## Costs

The cost breakdown names the real costs, as in the eBay offer text:

- **Material** — mean landed price of the purchases the material's stock came from
- **Verbrauchsmaterial** — the consumables of a built board (frozen calculation of the stock, D-1425)
- **Arbeit, Test, Gebühren und Rest** — what is left of the price

**Packing is never shown on its own** (Stefan 01.12./06.12.); it is part of the rest. A provider line of kind `packing` is
folded into the rest by the shop itself.

## Not there yet

- Technical data, categories and makers are part of the [[Data contract]] but not filled by Sales yet (makers: contact group
  «Urheber», Shop S1). See [[Roadmap]].
