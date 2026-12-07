<?php declare(strict_types=1);

/**
 * Plugin Name:       Taxmod Shop
 * Description:       Public shop window for the Taxonomy Modeller: product pages with variants, honest costs and buy links to the channels, search, and a handover page for several pieces.
 * Version: 0.1.0
 * Requires at least: 6.4
 * Requires PHP:      8.2
 * Author:            Stefan Fambach (SteFam), Claude (Anthropic AI)
 * License:           PolyForm-Noncommercial-1.0.0
 * License URI:       https://polyformproject.org/licenses/noncommercial/1.0.0
 * Text Domain:       taxmod-shop
 * GitHub Plugin URI: sfambach/wp_tax_shop
 * Primary Branch:    main
 */

if (! defined('ABSPATH')) {
    exit;
}

define('TAXMOD_SHOP_VERSION', '0.1.0');
define('TAXMOD_SHOP_FILE', __FILE__);

$taxmodShopAutoloader = __DIR__ . '/vendor/autoload.php';

if (! is_readable($taxmodShopAutoloader)) {
    add_action('admin_notices', static function (): void {
        echo '<div class="notice notice-error"><p>' . esc_html__('Taxmod Shop: vendor/autoload.php fehlt — bitte das Release-Paket installieren.', 'taxmod-shop') . '</p></div>';
    });

    return;
}

require $taxmodShopAutoloader;

(new TaxmodShop\WordPress\Plugin())->boot();
