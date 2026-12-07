<?php declare(strict_types=1);

namespace TaxmodShop\Core;

/** One way to support someone (GitHub Sponsors, Ko-fi, PayPal …). */
final class Donation
{
    public function __construct(public readonly string $kind, public readonly string $url)
    {
    }
}
