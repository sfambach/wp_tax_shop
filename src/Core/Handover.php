<?php declare(strict_types=1);

namespace TaxmodShop\Core;

/**
 * The handover page for buying several pieces (stage 1): a cart cannot be filled at eBay from outside, so the remembered
 * variants are grouped by channel, each with its «open at …» link; the buyer puts them into the channel's own cart, where
 * combined shipping applies.
 */
final class Handover
{
    /**
     * @param array<int, int> $wanted variant id → pieces
     * @return array{groups: array<string, list<array{product: Product, variant: Variant, pieces: int, link: BuyLink}>>, gone: list<array{product: Product, variant: Variant}>}
     */
    public static function of(Catalog $catalog, array $wanted): array
    {
        $groups = [];
        $gone   = [];

        foreach ($wanted as $id => $pieces) {
            $found = $catalog->variant((int) $id);

            if ($found === null) {
                continue;
            }

            [$product, $variant] = $found;
            $link                = $variant->isAvailable() ? self::best($variant->offers) : null;

            if ($link === null) {
                $gone[] = ['product' => $product, 'variant' => $variant];
                continue;
            }

            $groups[$link->channel][] = ['product' => $product, 'variant' => $variant, 'pieces' => max(1, min((int) $pieces, $variant->available)), 'link' => $link];
        }

        ksort($groups, SORT_NATURAL | SORT_FLAG_CASE);

        return ['groups' => $groups, 'gone' => $gone];
    }

    /**
     * Parses the remembered list as the page receives it: "12:2,15:1" (variant:pieces). At most 50 lines.
     *
     * @return array<int, int>
     */
    public static function parse(string $list): array
    {
        $out = [];

        foreach (array_slice(explode(',', $list), 0, 50) as $part) {
            if (preg_match('/^\s*(\d{1,12})\s*(?::\s*(\d{1,3}))?\s*$/', $part, $m) === 1 && (int) $m[1] > 0) {
                $out[(int) $m[1]] = max(1, (int) ($m[2] ?? 1));
            }
        }

        return $out;
    }

    /** @param list<BuyLink> $offers the offer with the most pieces */
    private static function best(array $offers): ?BuyLink
    {
        $best = null;

        foreach ($offers as $offer) {
            if ($best === null || $offer->quantity > $best->quantity) {
                $best = $offer;
            }
        }

        return $best;
    }
}
