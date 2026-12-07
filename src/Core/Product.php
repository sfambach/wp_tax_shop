<?php declare(strict_types=1);

namespace TaxmodShop\Core;

/** A product of the shop window: a project in a revision with its variants (shop concept «Produktmodell»). */
final class Product
{
    /**
     * @param list<Variant>          $variants
     * @param list<Maker>            $makers
     * @param array<string, string>  $facts      label → value, from the field catalogue
     * @param list<string>           $categories
     * @param list<Link>             $admin      jumps for signed-in staff (offer, material, revision, post editor …)
     */
    public function __construct(
        public readonly string $slug,
        public readonly string $title,
        public readonly string $summary,
        public readonly string $post,
        public readonly string $image,
        public readonly array $variants,
        public readonly array $makers,
        public readonly array $facts,
        public readonly array $categories,
        public readonly array $admin,
        public readonly string $since = '',
    ) {
    }

    public function isAvailable(): bool
    {
        foreach ($this->variants as $variant) {
            if ($variant->isAvailable()) {
                return true;
            }
        }

        return false;
    }

    /** The lowest price of the buyable variants, else of all; null without any price. */
    public function fromPrice(): ?Money
    {
        $priced = array_filter($this->variants, static fn (Variant $v): bool => $v->price !== null);
        $open   = array_filter($priced, static fn (Variant $v): bool => $v->isAvailable());
        $low    = null;

        foreach ($open !== [] ? $open : $priced as $variant) {
            if ($low === null || $variant->price->cents < $low->cents) {
                $low = $variant->price;
            }
        }

        return $low;
    }

    public function variant(int $id): ?Variant
    {
        foreach ($this->variants as $variant) {
            if ($variant->id === $id) {
                return $variant;
            }
        }

        return null;
    }

    /** All words a visitor may search for, lower case. */
    public function haystack(): string
    {
        return mb_strtolower(implode(' ', array_merge([$this->title, $this->summary], array_keys($this->facts), array_values($this->facts), $this->categories,
            array_map(static fn (Variant $v): string => $v->title, $this->variants), array_map(static fn (Maker $m): string => $m->name, $this->makers))));
    }
}
