<?php declare(strict_types=1);

namespace TaxmodShop\Core;

/** The originator of a design (contact group «Urheber»): name, where to find them, how to support them. No address. */
final class Maker
{
    /** @param list<Donation> $donations */
    public function __construct(
        public readonly string $name,
        public readonly string $website,
        public readonly string $github,
        public readonly string $forum,
        public readonly array $donations,
    ) {
    }
}
