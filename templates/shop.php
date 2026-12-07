<?php
/**
 * Shop page inside the site's theme. $content is already escaped by TaxmodShop\WordPress\Pages.
 * Classic themes (fambach.net: penguin) bring header and footer; block themes their template parts.
 *
 * @var string $content
 */

if (! defined('ABSPATH')) {
    exit;
}

if (wp_is_block_theme()) {
    // Parts are rendered before wp_head(), so the scripts they need are known there (import map of the navigation).
    ob_start();
    block_template_part('header');
    $taxmodShopHeader = (string) ob_get_clean();
    ob_start();
    block_template_part('footer');
    $taxmodShopFooter = (string) ob_get_clean();
    ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="wp-site-blocks">
<?php echo $taxmodShopHeader; // phpcs:ignore WordPress.Security.EscapeOutput -- core block markup ?>
<main id="taxmod-shop" class="taxmod-shop">
<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts ?>
</main>
<?php echo $taxmodShopFooter; // phpcs:ignore WordPress.Security.EscapeOutput -- core block markup ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
    <?php
    return;
}

get_header();
?>
<main id="taxmod-shop" class="taxmod-shop">
<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts ?>
</main>
<?php
get_footer();
