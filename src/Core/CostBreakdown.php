<?php declare(strict_types=1);

namespace TaxmodShop\Core;

/**
 * The honest cost breakdown of a variant (shop concept «Eckpfeiler»): what the price is made of. Packing is never shown on its
 * own (Stefan 01.12./06.12.): a packing line given by the provider is folded into the rest, which is price minus the shown lines.
 */
final class CostBreakdown
{
    /** @param list<CostLine> $lines */
    private function __construct(public readonly array $lines, public readonly ?CostLine $rest)
    {
    }

    /** @param list<CostLine> $given */
    public static function of(?Money $price, array $given, string $restLabel): self
    {
        $shown = array_values(array_filter($given, static fn (CostLine $l): bool => $l->kind !== CostLine::PACKING && $l->kind !== CostLine::REST));

        if ($price === null || $shown === []) {
            return new self($shown, null);
        }

        $rest = $price;

        foreach ($shown as $line) {
            $rest = $rest->minus($line->amount);
        }

        return new self($shown, $rest->cents >= 0 ? new CostLine(CostLine::REST, $restLabel, $rest) : null);
    }

    public function isEmpty(): bool
    {
        return $this->lines === [];
    }
}
