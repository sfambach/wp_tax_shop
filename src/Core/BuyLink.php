<?php declare(strict_types=1);

namespace TaxmodShop\Core;

/** Where a variant is bought (stage 1: the offer on a channel such as eBay). */
final class BuyLink
{
    public function __construct(public readonly string $channel, public readonly string $url, public readonly int $quantity)
    {
    }
}
