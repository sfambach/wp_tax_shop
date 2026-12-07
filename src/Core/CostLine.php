<?php declare(strict_types=1);

namespace TaxmodShop\Core;

/** One line of a variant's cost breakdown («Kostenaufstellung»). */
final class CostLine
{
    public const MATERIAL    = 'material';
    public const CONSUMABLES = 'consumables';
    public const WORK        = 'work';
    public const FEES        = 'fees';
    public const PACKING     = 'packing';
    public const REST        = 'rest';

    public function __construct(public readonly string $kind, public readonly string $label, public readonly Money $amount)
    {
    }
}
