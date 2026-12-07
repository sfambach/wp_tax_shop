<?php declare(strict_types=1);

namespace TaxmodShop\WordPress;

use TaxmodShop\Core\Catalog;

/**
 * The one place the shop reads its catalogue: the filter `taxmod_shop_catalog`, answered by the sales module (wp_tax_log_sales)
 * from the model. Read once per request. Without a provider the catalogue is empty — the shop shows no made-up products.
 */
final class CatalogSource
{
    public const FILTER = 'taxmod_shop_catalog';

    private static ?Catalog $catalog = null;

    public static function catalog(): Catalog
    {
        return self::$catalog ??= Catalog::fromProvided(has_filter(self::FILTER) ? apply_filters(self::FILTER, null, ['language' => self::language()]) : []);
    }

    public static function hasProvider(): bool
    {
        return has_filter(self::FILTER) !== false;
    }

    private static function language(): string
    {
        return function_exists('determine_locale') ? (string) determine_locale() : 'de_DE';
    }
}
