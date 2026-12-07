<?php declare(strict_types=1);

namespace TaxmodShop\Tests\Core;

use PHPUnit\Framework\TestCase;
use TaxmodShop\Core\Catalog;
use TaxmodShop\Core\CostLine;
use TaxmodShop\Core\Handover;

final class CatalogTest extends TestCase
{
    private static function provided(): array
    {
        return [
            [
                'slug' => 'atari-2600-cart-reader-2-0', 'title' => 'Atari 2600 Cart Reader 2.0', 'summary' => 'Reads Atari carts.', 'since' => '2026-12-01',
                'post' => 'https://www.fambach.net/atari/', 'image' => 'javascript:alert(1)', 'categories' => ['Retro', 'Atari'],
                'facts' => ['Versorgung' => '5 V', 'Leer' => ''],
                'makers' => [['name' => 'Someone', 'github' => 'https://github.com/x', 'donations' => [['kind' => 'Ko-fi', 'url' => 'https://ko-fi.com/x'], ['url' => 'ftp://bad']]]],
                'variants' => [
                    ['id' => 11, 'title' => 'Platine', 'price' => 4.9, 'postage' => 2.9, 'available' => 3,
                        'offers' => [['channel' => 'eBay', 'url' => 'https://www.ebay.de/itm/1', 'quantity' => 3]],
                        'costs' => [['kind' => 'material', 'label' => 'Platine', 'amount' => 1.2], ['kind' => 'packing', 'label' => 'Verpackung', 'amount' => 0.5]]],
                    ['id' => 12, 'title' => 'Aufgebaut', 'price' => 19.9, 'available' => 0, 'offers' => []],
                ],
            ],
            ['slug' => 'sold-out', 'title' => 'Sold out', 'variants' => [['id' => 20, 'title' => 'Kit', 'price' => 5, 'available' => 0, 'offers' => [['channel' => 'eBay', 'url' => 'https://www.ebay.de/itm/2']]]]],
            ['slug' => 'no-variants', 'title' => 'Broken', 'variants' => []],
            ['slug' => 'Atari 2600 Cart Reader 2.0', 'title' => 'Duplicate after slugging', 'variants' => [['id' => 30, 'title' => 'x', 'available' => 1]]],
            'garbage',
        ];
    }

    public function testReadsOnlyWellFormedProducts(): void
    {
        $catalog = Catalog::fromProvided(self::provided());

        self::assertSame(['atari-2600-cart-reader-2-0', 'sold-out'], array_map(static fn ($p) => $p->slug, $catalog->products));
        $p = $catalog->bySlug('atari-2600-cart-reader-2-0');
        self::assertSame('', $p->image, 'javascript: address dropped');
        self::assertSame(['Versorgung' => '5 V'], $p->facts);
        self::assertCount(1, $p->makers[0]->donations);
        self::assertSame(490, $p->fromPrice()->cents);
    }

    public function testShowsOnlyBuyableAndSearches(): void
    {
        $catalog = Catalog::fromProvided(self::provided());

        self::assertCount(1, $catalog->shown());
        self::assertCount(1, $catalog->shown('atari 5 v'));
        self::assertCount(0, $catalog->shown('atari c64'));
        self::assertCount(1, $catalog->shown('', 'Retro'));
        self::assertCount(0, $catalog->shown('', 'C64'));
        self::assertSame(['Atari', 'Retro'], $catalog->categories());
        self::assertNotNull($catalog->bySlug('sold-out'), 'sold out stays reachable by its address');
    }

    public function testCostsNeverShowPackingOnItsOwn(): void
    {
        $variant   = Catalog::fromProvided(self::provided())->bySlug('atari-2600-cart-reader-2-0')->variants[0];
        $breakdown = $variant->breakdown('Rest');

        self::assertSame(['Platine'], array_map(static fn (CostLine $l) => $l->label, $breakdown->lines));
        self::assertSame(370, $breakdown->rest->amount->cents, 'packing folded into the rest: 4.90 - 1.20');
    }

    public function testHandoverGroupsByChannel(): void
    {
        $catalog = Catalog::fromProvided(self::provided());
        $found   = Handover::of($catalog, Handover::parse('11:5, 12:1, 99:1, x:2, 20'));

        self::assertSame(['eBay'], array_keys($found['groups']));
        self::assertSame(3, $found['groups']['eBay'][0]['pieces'], 'capped at what is available');
        self::assertCount(2, $found['gone']);
    }
}
