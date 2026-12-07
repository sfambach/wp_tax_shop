# Installation

## Requirements

- WordPress 6.4 or newer, PHP 8.2 or newer
- [Taxonomy Modeller](https://github.com/sfambach/wp-taxonomy-modeler) and [Taxmod Sales](https://github.com/sfambach/wp_tax_log_sales)
  with the shop catalogue (Sales PR #61 or newer). Without Taxmod Sales the shop runs but stays empty.
- Pretty permalinks (any setting except «Plain»)

## Install and update

The plugin is distributed through GitHub releases, not wordpress.org.

1. Install the release ZIP `wp_tax_shop-vX.Y.Z.zip` once (Plugins › Add New › Upload), or let the
   [WP GitHub Updater](https://github.com/sfambach/wp-github-updater) do it.
2. Activate «Taxmod Shop». The addresses `/shop/…` are registered once per version; no manual «save permalinks» needed.
3. Updates appear in the normal WordPress update screen through the WP GitHub Updater (header `GitHub Plugin URI:
   sfambach/wp_tax_shop`).

## Switch off

Deactivating removes the `/shop/` addresses again. No data is stored by the plugin except the option
`taxmod_shop_donations` (see [[Settings]]), so nothing has to be cleaned up.

## Menu

Point the menu item «Shop» to `https://<site>/shop/` once the shop is live (today it leads to the eBay seller list —
stage 0).
