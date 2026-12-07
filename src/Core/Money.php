<?php declare(strict_types=1);

namespace TaxmodShop\Core;

/** An amount in a currency, kept in cents so sums do not drift. */
final class Money
{
    private function __construct(public readonly int $cents, public readonly string $currency)
    {
    }

    public static function of(float $amount, string $currency = 'EUR'): self
    {
        return new self((int) round($amount * 100), strtoupper($currency) ?: 'EUR');
    }

    public static function fromProvided(mixed $amount, mixed $currency = 'EUR'): ?self
    {
        if (! is_numeric($amount)) {
            return null;
        }

        return self::of((float) $amount, is_string($currency) && $currency !== '' ? $currency : 'EUR');
    }

    public function amount(): float
    {
        return $this->cents / 100;
    }

    public function minus(self $other): self
    {
        return new self($this->cents - $other->cents, $this->currency);
    }

    public function plus(self $other): self
    {
        return new self($this->cents + $other->cents, $this->currency);
    }

    public function isPositive(): bool
    {
        return $this->cents > 0;
    }
}
