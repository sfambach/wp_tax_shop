<?php declare(strict_types=1);

namespace TaxmodShop\WordPress;

/**
 * Taxmod Shop: the public shop window (stage 1). Only what the shop alone needs lives here (Stefan 06.12.): pages, search,
 * handover, notices. Products, offers, stock and reservations stay in the sales and stock modules; switching this plugin off
 * leaves them untouched.
 */
final class Plugin
{
    public function boot(): void
    {
        add_action('init', [Routes::class, 'register']);
        add_filter('query_vars', static fn (array $vars): array => array_merge($vars, [Routes::VAR]));
        add_action('template_redirect', [Front\Router::class, 'route']);
        register_deactivation_hook(TAXMOD_SHOP_FILE, [Routes::class, 'forget']);
    }
}
