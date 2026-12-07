<?php declare(strict_types=1);

namespace TaxmodShop\Core;

/** A labelled address (admin jumps, data sheets). */
final class Link
{
    public function __construct(public readonly string $label, public readonly string $url)
    {
    }
}
