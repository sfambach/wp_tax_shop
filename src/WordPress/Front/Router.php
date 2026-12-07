<?php declare(strict_types=1);

namespace TaxmodShop\WordPress\Front;

use TaxmodShop\WordPress\CatalogSource;
use TaxmodShop\WordPress\Routes;

/** Answers the shop's addresses inside the site's theme (header, menu, footer stay the site's own). */
final class Router
{
    private static string $title = '';

    public static function route(): void
    {
        $page = (string) get_query_var(Routes::VAR);

        if ($page === '') {
            return;
        }

        $catalog = CatalogSource::catalog();
        $pages   = new Pages($catalog);
        $status  = 200;

        if ($page === Routes::HOME) {
            self::$title = __('Shop', 'taxmod-shop');
            $html        = $pages->home(self::param('q'), self::param('kategorie'));
        } elseif ($page === Routes::HANDOVER) {
            self::$title = __('Mehrere Artikel kaufen', 'taxmod-shop');
            $html        = $pages->handover(self::param('w'));
            add_filter('wp_robots', 'wp_robots_no_robots');
            nocache_headers();
            defined('DONOTCACHEPAGE') || define('DONOTCACHEPAGE', true);
        } else {
            $product = $catalog->bySlug(substr($page, 2));

            if ($product === null) {
                $status      = 404;
                self::$title = __('Produkt nicht gefunden', 'taxmod-shop');
                $html        = $pages->missing();
                add_filter('wp_robots', 'wp_robots_no_robots');
            } else {
                self::$title = $product->title;
                $html        = $pages->product($product, current_user_can('edit_posts'));
            }
        }

        add_filter('document_title_parts', static function (array $parts): array {
            $parts['title'] = self::$title;

            return $parts;
        });
        add_filter('body_class', static fn (array $classes): array => array_merge($classes, ['taxmod-shop-page']));
        add_action('wp_enqueue_scripts', [self::class, 'assets']);

        global $wp_query;
        $wp_query->is_404 = $status === 404;
        status_header($status);
        self::render($html);
        exit;
    }

    public static function assets(): void
    {
        wp_enqueue_style('taxmod-shop', plugins_url('assets/shop.css', TAXMOD_SHOP_FILE), [], TAXMOD_SHOP_VERSION);
        wp_enqueue_script('taxmod-shop', plugins_url('assets/shop.js', TAXMOD_SHOP_FILE), [], TAXMOD_SHOP_VERSION, ['in_footer' => true, 'strategy' => 'defer']);
        wp_localize_script('taxmod-shop', 'taxmodShop', [
            'handover' => Routes::handover(),
            'added'    => __('Gemerkt', 'taxmod-shop'),
        ]);
    }

    private static function render(string $html): void
    {
        $template = dirname(TAXMOD_SHOP_FILE) . '/templates/shop.php';
        $content  = $html;
        include $template;
    }

    private static function param(string $key): string
    {
        $value = isset($_GET[$key]) && is_string($_GET[$key]) ? wp_unslash($_GET[$key]) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- public read-only search

        return mb_substr(sanitize_text_field($value), 0, 200);
    }
}
