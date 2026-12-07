<?php declare(strict_types=1);

namespace TaxmodShop\WordPress;

/** The public addresses of the shop window: /shop/, /shop/<product>/, /shop/uebergabe/. */
final class Routes
{
    public const VAR      = 'taxmod_shop';
    public const HOME     = 'home';
    public const HANDOVER = 'uebergabe';
    private const BUILT   = 'taxmod_shop_rewrite';

    public static function base(): string
    {
        return 'shop';
    }

    public static function register(): void
    {
        $base = self::base();
        add_rewrite_rule('^' . $base . '/?$', 'index.php?' . self::VAR . '=' . self::HOME, 'top');
        add_rewrite_rule('^' . $base . '/' . self::HANDOVER . '/?$', 'index.php?' . self::VAR . '=' . self::HANDOVER, 'top');
        add_rewrite_rule('^' . $base . '/([a-z0-9-]+)/?$', 'index.php?' . self::VAR . '=p:$matches[1]', 'top');

        // P2: the rules are written once per release, never on every request.
        if (get_option(self::BUILT) !== TAXMOD_SHOP_VERSION) {
            flush_rewrite_rules(false);
            update_option(self::BUILT, TAXMOD_SHOP_VERSION, true);
        }
    }

    public static function forget(): void
    {
        delete_option(self::BUILT);
        flush_rewrite_rules(false);
    }

    public static function home(): string
    {
        return home_url('/' . self::base() . '/');
    }

    public static function product(string $slug): string
    {
        return home_url('/' . self::base() . '/' . rawurlencode($slug) . '/');
    }

    public static function handover(): string
    {
        return home_url('/' . self::base() . '/' . self::HANDOVER . '/');
    }
}
