<?php declare(strict_types=1);

namespace TaxmodShop\Core;

/** One variant of a product (bare board, kit, built and tested …): its own material, price, stock and offers. */
final class Variant
{
    /**
     * @param list<CostLine> $costs as provided; shown through {@see CostBreakdown}
     * @param list<BuyLink>  $offers
     */
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly ?Money $price,
        public readonly ?Money $postage,
        public readonly int $available,
        public readonly array $offers,
        public readonly array $costs,
        public readonly string $expected = '',
    ) {
    }

    /** Buyable: pieces left and somewhere to buy them. */
    public function isAvailable(): bool
    {
        return $this->available > 0 && $this->offers !== [];
    }

    public function breakdown(string $restLabel): CostBreakdown
    {
        return CostBreakdown::of($this->price, $this->costs, $restLabel);
    }
}
