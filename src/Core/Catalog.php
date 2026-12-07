<?php declare(strict_types=1);

namespace TaxmodShop\Core;

/**
 * The shop window's catalogue, read from what the sales module provides (filter `taxmod_shop_catalog`). The shop keeps no data
 * of its own: products, variants, prices, stock and offers live in the model and the sales module.
 */
final class Catalog
{
    /** @param list<Product> $products */
    private function __construct(public readonly array $products)
    {
    }

    /** @param mixed $provided list of product arrays (see README «Data contract»); anything malformed is left out */
    public static function fromProvided(mixed $provided): self
    {
        $products = [];
        $slugs    = [];

        foreach (is_array($provided) ? $provided : [] as $row) {
            $product = is_array($row) ? self::product($row) : null;

            if ($product !== null && ! isset($slugs[$product->slug])) {
                $slugs[$product->slug] = true;
                $products[]            = $product;
            }
        }

        return new self($products);
    }

    public function bySlug(string $slug): ?Product
    {
        foreach ($this->products as $product) {
            if ($product->slug === $slug) {
                return $product;
            }
        }

        return null;
    }

    /**
     * What the start page and search show: only what can be bought (sold out is not advertised), newest first, filtered by the
     * search words (all must match) and a category.
     *
     * @return list<Product>
     */
    public function shown(string $search = '', string $category = ''): array
    {
        $words = array_filter(preg_split('/\s+/u', mb_strtolower(trim($search))) ?: []);
        $hits  = array_filter($this->products, static function (Product $p) use ($words, $category): bool {
            if (! $p->isAvailable() || ($category !== '' && ! in_array($category, $p->categories, true))) {
                return false;
            }

            $hay = $p->haystack();

            foreach ($words as $word) {
                if (! str_contains($hay, $word)) {
                    return false;
                }
            }

            return true;
        });

        usort($hits, static fn (Product $a, Product $b): int => [$b->since, $a->title] <=> [$a->since, $b->title]);

        return array_values($hits);
    }

    /** @return list<string> the categories of the products that can be bought, sorted */
    public function categories(): array
    {
        $all = [];

        foreach ($this->products as $product) {
            if ($product->isAvailable()) {
                foreach ($product->categories as $category) {
                    $all[$category] = true;
                }
            }
        }

        $all = array_keys($all);
        sort($all, SORT_NATURAL | SORT_FLAG_CASE);

        return $all;
    }

    /** The variant with this id and its product. @return array{0: Product, 1: Variant}|null */
    public function variant(int $id): ?array
    {
        foreach ($this->products as $product) {
            $variant = $product->variant($id);

            if ($variant !== null) {
                return [$product, $variant];
            }
        }

        return null;
    }

    // ── Reading the provided arrays ──

    private static function product(array $row): ?Product
    {
        $slug  = self::slug(self::text($row['slug'] ?? ''));
        $title = self::text($row['title'] ?? '');

        if ($slug === '' || $title === '') {
            return null;
        }

        $variants = array_values(array_filter(array_map(static fn (mixed $v): ?Variant => is_array($v) ? self::variantOf($v) : null, self::list($row['variants'] ?? []))));

        if ($variants === []) {
            return null;
        }

        $facts = [];

        foreach (is_array($row['facts'] ?? null) ? $row['facts'] : [] as $label => $value) {
            if (is_string($label) && self::text($value) !== '') {
                $facts[self::text($label)] = self::text($value);
            }
        }

        return new Product(
            $slug,
            $title,
            self::text($row['summary'] ?? ''),
            self::url($row['post'] ?? ''),
            self::url($row['image'] ?? ''),
            $variants,
            array_values(array_filter(array_map(static fn (mixed $m): ?Maker => is_array($m) ? self::maker($m) : null, self::list($row['makers'] ?? [])))),
            $facts,
            array_values(array_unique(array_filter(array_map(self::text(...), self::list($row['categories'] ?? []))))),
            self::links($row['admin'] ?? []),
            preg_match('/^\d{4}-\d{2}-\d{2}/', self::text($row['since'] ?? '')) === 1 ? substr(self::text($row['since']), 0, 10) : '',
        );
    }

    private static function variantOf(array $row): ?Variant
    {
        $id    = (int) ($row['id'] ?? 0);
        $title = self::text($row['title'] ?? '');

        if ($id <= 0 || $title === '') {
            return null;
        }

        $currency = $row['currency'] ?? 'EUR';
        $offers   = [];

        foreach (self::list($row['offers'] ?? []) as $offer) {
            $url = is_array($offer) ? self::url($offer['url'] ?? '') : '';

            if ($url !== '' && self::text($offer['channel'] ?? '') !== '') {
                $offers[] = new BuyLink(self::text($offer['channel']), $url, max(0, (int) ($offer['quantity'] ?? 0)));
            }
        }

        $costs = [];

        foreach (self::list($row['costs'] ?? []) as $cost) {
            $amount = is_array($cost) ? Money::fromProvided($cost['amount'] ?? null, $currency) : null;

            if ($amount !== null && self::text($cost['label'] ?? '') !== '') {
                $costs[] = new CostLine(self::text($cost['kind'] ?? CostLine::MATERIAL), self::text($cost['label']), $amount);
            }
        }

        $price = Money::fromProvided($row['price'] ?? null, $currency);

        return new Variant($id, $title, $price !== null && $price->isPositive() ? $price : null, Money::fromProvided($row['postage'] ?? null, $currency),
            max(0, (int) ($row['available'] ?? 0)), $offers, $costs, self::text($row['expected'] ?? ''));
    }

    private static function maker(array $row): ?Maker
    {
        $name = self::text($row['name'] ?? '');

        if ($name === '') {
            return null;
        }

        $donations = [];

        foreach (self::list($row['donations'] ?? []) as $d) {
            $url = is_array($d) ? self::url($d['url'] ?? '') : '';

            if ($url !== '') {
                $donations[] = new Donation(self::text($d['kind'] ?? '') ?: (string) parse_url($url, PHP_URL_HOST), $url);
            }
        }

        return new Maker($name, self::url($row['website'] ?? ''), self::url($row['github'] ?? ''), self::text($row['forum'] ?? ''), $donations);
    }

    /** @return list<Link> */
    private static function links(mixed $rows): array
    {
        $out = [];

        foreach (self::list($rows) as $row) {
            $url = is_array($row) ? self::url($row['url'] ?? '') : '';

            if ($url !== '' && self::text($row['label'] ?? '') !== '') {
                $out[] = new Link(self::text($row['label']), $url);
            }
        }

        return $out;
    }

    private static function list(mixed $value): array
    {
        return is_array($value) ? array_values($value) : [];
    }

    private static function text(mixed $value): string
    {
        return is_scalar($value) ? trim(preg_replace('/[\x{00A0}\s]+/u', ' ', (string) $value) ?? '') : '';
    }

    /** Only http(s) addresses; anything else (javascript:, data:) is dropped. */
    private static function url(mixed $value): string
    {
        $url = self::text($value);

        return preg_match('#^https?://[^\s<>"]+$#i', $url) === 1 ? $url : '';
    }

    public static function slug(string $text): string
    {
        $text = strtr(mb_strtolower($text), ['ä' => 'ae', 'ö' => 'oe', 'ü' => 'ue', 'ß' => 'ss']);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';

        return trim($text, '-');
    }
}
