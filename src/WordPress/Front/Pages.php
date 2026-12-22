<?php declare(strict_types=1);

namespace TaxmodShop\WordPress\Front;

use TaxmodShop\WordPress\Routes;

use TaxmodShop\Core\BuyLink;
use TaxmodShop\Core\Catalog;
use TaxmodShop\Core\CostLine;
use TaxmodShop\Core\Handover;
use TaxmodShop\Core\Maker;
use TaxmodShop\Core\Money;
use TaxmodShop\Core\Product;
use TaxmodShop\Core\Variant;

/**
 * The shop window's pages as escaped HTML (returned, never echoed — R4). Looks come from assets/shop.css only (S5).
 */
final class Pages
{
    /** Own ways to support the blog (option, list of ['kind' => …, 'url' => …]); none → no button. */
    public const DONATIONS = 'taxmod_shop_donations';

    public function __construct(private readonly Catalog $catalog)
    {
    }

    public function home(string $search, string $category): string
    {
        $shown = $this->catalog->shown($search, $category);
        $html  = '<header class="taxmod-shop-head"><h1>' . esc_html__('Shop', 'taxmod-shop') . '</h1>' . $this->cartLink() . '</header>';
        $html .= '<p class="taxmod-shop-lead">' . esc_html__('Übrige Platinen, Kits und reparierte Retro-Hardware aus meinen Projekten. Selbst aufgebaut und getestet, ehrlich kalkuliert. Gekauft wird beim jeweiligen Marktplatz.', 'taxmod-shop') . '</p>';
        $html .= $this->searchForm($search, $category);

        if ($shown === []) {
            $html .= '<p class="taxmod-shop-empty">' . ($search !== '' || $category !== ''
                ? esc_html__('Dazu gibt es gerade nichts. Probiert es mit einem anderen Wort.', 'taxmod-shop')
                : esc_html__('Gerade ist nichts im Angebot. Schaut bald wieder vorbei.', 'taxmod-shop')) . '</p>';

            return $html;
        }

        $html .= '<ul class="taxmod-shop-grid">';

        foreach ($shown as $product) {
            $html .= '<li class="taxmod-shop-card"><a href="' . esc_url(Routes::product($product->slug)) . '">'
                . ($product->image !== '' ? '<img src="' . esc_url($product->image) . '" alt="' . esc_attr($product->title) . '" loading="lazy">' : '<span class="taxmod-shop-noimage" aria-hidden="true"></span>')
                . '<span class="taxmod-shop-card-title">' . esc_html($product->title) . '</span>'
                . ($product->fromPrice() !== null ? '<span class="taxmod-shop-card-price">' . esc_html(sprintf(__('ab %s', 'taxmod-shop'), self::money($product->fromPrice()))) . '</span>' : '')
                . '</a></li>';
        }

        return $html . '</ul>';
    }

    public function product(Product $product, bool $staff): string
    {
        $html  = '<nav class="taxmod-shop-crumbs"><a href="' . esc_url(Routes::home()) . '">' . esc_html__('Shop', 'taxmod-shop') . '</a> › ' . esc_html($product->title) . '</nav>';
        $html .= $staff ? $this->adminBar($product) : '';
        $html .= '<header class="taxmod-shop-head"><h1>' . esc_html($product->title) . '</h1>' . $this->cartLink() . '</header>';
        $html .= '<div class="taxmod-shop-product">';
        $html .= $product->image !== '' ? '<figure class="taxmod-shop-figure"><img src="' . esc_url($product->image) . '" alt="' . esc_attr($product->title) . '"></figure>' : '';
        $html .= '<div class="taxmod-shop-main">';
        $html .= $product->summary !== '' ? '<p class="taxmod-shop-summary">' . esc_html($product->summary) . '</p>' : '';
        $html .= $product->post !== '' ? '<p><a class="taxmod-shop-post" href="' . esc_url($product->post) . '">' . esc_html__('Zum Projektbeitrag mit Anleitung, Schaltplan und Quellen', 'taxmod-shop') . '</a></p>' : '';

        if (! $product->isAvailable()) {
            $html .= '<p class="taxmod-shop-out">' . esc_html__('Derzeit nicht verfügbar.', 'taxmod-shop') . '</p>';
        }

        foreach ($product->variants as $variant) {
            $html .= $this->variant($product, $variant);
        }

        $html .= '</div></div>';
        $html .= $this->facts($product);
        $html .= $this->makers($product->makers);
        $html .= $this->support();

        return $html;
    }

    public function handover(string $list): string
    {
        $found = Handover::of($this->catalog, Handover::parse($list));
        $html  = '<nav class="taxmod-shop-crumbs"><a href="' . esc_url(Routes::home()) . '">' . esc_html__('Shop', 'taxmod-shop') . '</a> › ' . esc_html__('Mehrere Artikel kaufen', 'taxmod-shop') . '</nav>';
        $html .= '<header class="taxmod-shop-head"><h1>' . esc_html__('Mehrere Artikel kaufen', 'taxmod-shop') . '</h1></header>';

        if ($found['groups'] === [] && $found['gone'] === []) {
            return $html . '<p class="taxmod-shop-empty">' . esc_html__('Ihr habt euch noch nichts gemerkt.', 'taxmod-shop') . '</p>';
        }

        $html .= '<p class="taxmod-shop-lead">' . esc_html__('Einen gemeinsamen Warenkorb über mehrere Angebote kann ich euch leider nicht füllen. Öffnet die Artikel nacheinander und legt sie beim Marktplatz in den Warenkorb, dann gilt dort der Kombiversand.', 'taxmod-shop') . '</p>';

        foreach ($found['groups'] as $channel => $rows) {
            $html .= '<section class="taxmod-shop-group"><h2>' . esc_html(sprintf(__('Bei %s', 'taxmod-shop'), $channel)) . '</h2><ol class="taxmod-shop-list">';

            foreach ($rows as $row) {
                $html .= '<li><span class="taxmod-shop-list-name">' . esc_html($row['product']->title . ' – ' . $row['variant']->title) . '</span>'
                    . '<span class="taxmod-shop-list-pieces">' . esc_html(sprintf(_n('%s Stück', '%s Stück', $row['pieces'], 'taxmod-shop'), number_format_i18n($row['pieces']))) . '</span>'
                    . $this->buyButton($row['link'], 'taxmod-shop-list-open')
                    . '<button type="button" class="taxmod-shop-forget" data-taxmod-shop-forget="' . esc_attr((string) $row['variant']->id) . '">' . esc_html__('Entfernen', 'taxmod-shop') . '</button></li>';
            }

            $html .= '</ol></section>';
        }

        if ($found['gone'] !== []) {
            $html .= '<section class="taxmod-shop-group"><h2>' . esc_html__('Nicht mehr verfügbar', 'taxmod-shop') . '</h2><ul class="taxmod-shop-list">';

            foreach ($found['gone'] as $row) {
                $html .= '<li><a href="' . esc_url(Routes::product($row['product']->slug)) . '">' . esc_html($row['product']->title . ' – ' . $row['variant']->title) . '</a>'
                    . '<button type="button" class="taxmod-shop-forget" data-taxmod-shop-forget="' . esc_attr((string) $row['variant']->id) . '">' . esc_html__('Entfernen', 'taxmod-shop') . '</button></li>';
            }

            $html .= '</ul></section>';
        }

        return $html;
    }

    public function missing(): string
    {
        return '<header class="taxmod-shop-head"><h1>' . esc_html__('Produkt nicht gefunden', 'taxmod-shop') . '</h1></header>'
            . '<p><a href="' . esc_url(Routes::home()) . '">' . esc_html__('Zurück zum Shop', 'taxmod-shop') . '</a></p>';
    }

    // ── Parts ──

    private function variant(Product $product, Variant $variant): string
    {
        $html  = '<section class="taxmod-shop-variant' . ($variant->isAvailable() ? '' : ' is-out') . '">';
        $html .= '<h2>' . esc_html($variant->title) . '</h2>';
        $html .= '<p class="taxmod-shop-price">' . ($variant->price !== null ? esc_html(self::money($variant->price)) : esc_html__('Preis auf Anfrage', 'taxmod-shop'))
            . ($variant->postage !== null ? ' <span class="taxmod-shop-postage">' . esc_html(sprintf(__('zzgl. %s Versand', 'taxmod-shop'), self::money($variant->postage))) . '</span>' : '') . '</p>';
        $html .= $this->costs($variant);

        if ($variant->isAvailable()) {
            $html .= '<p class="taxmod-shop-stock">' . esc_html(sprintf(_n('%s Stück verfügbar', '%s Stück verfügbar', $variant->available, 'taxmod-shop'), number_format_i18n($variant->available))) . '</p>';
            $html .= '<aside class="taxmod-shop-maker-note"><strong>' . esc_html__('Maker-Projekt, kein fertiges Produkt.', 'taxmod-shop') . '</strong> '
                . esc_html__('Selbst aufgebaut und getestet, kann aber trotzdem Fehler enthalten. Bei Fragen helfe ich gern, eine Grundlagenschulung kann ich aber nicht geben.', 'taxmod-shop') . '</aside>';
            $html .= '<div class="taxmod-shop-buy">';

            foreach ($variant->offers as $offer) {
                $html .= $this->buyButton($offer, 'taxmod-shop-button');
            }

            $html .= '<button type="button" class="taxmod-shop-remember" data-taxmod-shop-remember="' . esc_attr((string) $variant->id) . '">' . esc_html__('Merken für Mehrfachkauf', 'taxmod-shop') . '</button></div>';
        } else {
            $html .= '<p class="taxmod-shop-out">' . esc_html__('Derzeit nicht verfügbar.', 'taxmod-shop') . ($variant->expected !== '' ? ' ' . esc_html($variant->expected) : '') . '</p>';
        }

        return $html . '</section>';
    }

    private function costs(Variant $variant): string
    {
        $breakdown = $variant->breakdown(__('Arbeit, Test, Gebühren und Rest', 'taxmod-shop'));

        if ($breakdown->isEmpty()) {
            return '';
        }

        $html = '<details class="taxmod-shop-costs"><summary>' . esc_html__('So setzt sich der Preis zusammen', 'taxmod-shop') . '</summary><table><caption>'
            . esc_html(sprintf(__('Kostenaufstellung %s', 'taxmod-shop'), $variant->title)) . '</caption><tbody>';

        foreach (array_merge($breakdown->lines, $breakdown->rest !== null ? [$breakdown->rest] : []) as $line) {
            $html .= '<tr><th scope="row">' . esc_html($line->label) . '</th><td>' . esc_html(self::money($line->amount)) . '</td></tr>';
        }

        return $html . '</tbody></table></details>';
    }

    private function buyButton(BuyLink $link, string $class): string
    {
        return '<a class="' . esc_attr($class) . '" href="' . esc_url($link->url) . '" target="_blank" rel="noopener nofollow" title="'
            . esc_attr(sprintf(__('Angebot bei %s öffnen (neuer Tab)', 'taxmod-shop'), $link->channel)) . '">'
            . esc_html(sprintf(__('Kaufen bei %s', 'taxmod-shop'), $link->channel)) . '</a>';
    }

    private function facts(Product $product): string
    {
        if ($product->facts === []) {
            return '';
        }

        $html = '<section class="taxmod-shop-facts"><h2>' . esc_html__('Technische Daten', 'taxmod-shop') . '</h2><table><caption>'
            . esc_html(sprintf(__('Technische Daten %s', 'taxmod-shop'), $product->title)) . '</caption><tbody>';

        foreach ($product->facts as $label => $value) {
            $html .= '<tr><th scope="row">' . esc_html($label) . '</th><td>' . esc_html($value) . '</td></tr>';
        }

        return $html . '</tbody></table></section>';
    }

    /** @param list<Maker> $makers */
    private function makers(array $makers): string
    {
        if ($makers === []) {
            return '';
        }

        $html = '<section class="taxmod-shop-makers"><h2>' . esc_html__('Original-Design', 'taxmod-shop') . '</h2>';

        foreach ($makers as $maker) {
            $where = array_filter([
                $maker->website !== '' ? '<a href="' . esc_url($maker->website) . '" target="_blank" rel="noopener">' . esc_html__('Website', 'taxmod-shop') . '</a>' : '',
                $maker->github !== '' ? '<a href="' . esc_url($maker->github) . '" target="_blank" rel="noopener">GitHub</a>' : '',
                $maker->forum !== '' ? esc_html(sprintf(__('Forum: %s', 'taxmod-shop'), $maker->forum)) : '',
            ]);
            $html .= '<p>' . esc_html(sprintf(__('Original-Design von %s', 'taxmod-shop'), $maker->name)) . ($where !== [] ? ' · ' . implode(' · ', $where) : '') . '</p>';

            if ($maker->donations !== []) {
                $html .= '<p class="taxmod-shop-donate">' . esc_html__('Wenn ihr wollt, spendet dem Erfinder etwas:', 'taxmod-shop') . ' ';

                foreach ($maker->donations as $donation) {
                    $html .= '<a class="taxmod-shop-donate-link" href="' . esc_url($donation->url) . '" rel="noopener" target="_blank" title="'
                        . esc_attr(sprintf(__('%1$s unterstützen über %2$s', 'taxmod-shop'), $maker->name, $donation->kind)) . '">' . esc_html($donation->kind) . '</a> ';
                }

                $html .= '</p>';
            }
        }

        return $html . '</section>';
    }

    private function support(): string
    {
        $ways = array_filter((array) get_option(self::DONATIONS, []), static fn (mixed $w): bool => is_array($w) && is_string($w['url'] ?? null) && preg_match('#^https://#', $w['url']) === 1);

        if ($ways === []) {
            return '';
        }

        $html = '<aside class="taxmod-shop-support"><h2>' . esc_html__('Blog unterstützen', 'taxmod-shop') . '</h2><p>'
            . esc_html__('Euch gefallen die Projekte? Ganz ohne Kauf könnt ihr hier etwas in die Kaffeekasse werfen.', 'taxmod-shop') . '</p><p>';

        foreach ($ways as $way) {
            $kind  = is_string($way['kind'] ?? null) && $way['kind'] !== '' ? $way['kind'] : (string) wp_parse_url($way['url'], PHP_URL_HOST);
            $html .= '<a class="taxmod-shop-donate-link" href="' . esc_url($way['url']) . '" rel="noopener" target="_blank" title="'
                . esc_attr(sprintf(__('Stefan\'s WebBlog unterstützen über %s', 'taxmod-shop'), $kind)) . '">' . esc_html($kind) . '</a> ';
        }

        return $html . '</p></aside>';
    }

    /** Jumps for signed-in staff (shop concept «Admin-Absprünge»): the provider's links plus the post editor. */
    private function adminBar(Product $product): string
    {
        $links = $product->admin;
        $post  = $product->post !== '' ? url_to_postid($product->post) : 0;

        if ($post > 0 && current_user_can('edit_post', $post)) {
            $links[] = new \TaxmodShop\Core\Link(__('Beitrag bearbeiten', 'taxmod-shop'), (string) get_edit_post_link($post, 'raw'));
        }

        if ($links === []) {
            return '';
        }

        $html = '<nav class="taxmod-shop-admin" aria-label="' . esc_attr__('Verwaltung', 'taxmod-shop') . '">';

        foreach ($links as $link) {
            $html .= '<a href="' . esc_url($link->url) . '" target="_blank" rel="noopener">' . esc_html($link->label) . '</a>';
        }

        return $html . '</nav>';
    }

    private function cartLink(): string
    {
        return '<a class="taxmod-shop-cart" href="' . esc_url(Routes::handover()) . '" hidden>' . esc_html__('Gemerkt', 'taxmod-shop') . ' <span class="taxmod-shop-cart-count">0</span></a>';
    }

    private function searchForm(string $search, string $category): string
    {
        $html = '<form class="taxmod-shop-search" role="search" method="get" action="' . esc_url(Routes::home()) . '">'
            . '<label><span class="screen-reader-text">' . esc_html__('Im Shop suchen', 'taxmod-shop') . '</span>'
            . '<input type="search" name="q" value="' . esc_attr($search) . '" placeholder="' . esc_attr__('Suchen …', 'taxmod-shop') . '" maxlength="200"></label>';
        $categories = $this->catalog->categories();

        if ($categories !== []) {
            $html .= '<label><span class="screen-reader-text">' . esc_html__('Kategorie', 'taxmod-shop') . '</span><select name="kategorie"><option value="">' . esc_html__('Alle Kategorien', 'taxmod-shop') . '</option>';

            foreach ($categories as $c) {
                $html .= '<option value="' . esc_attr($c) . '"' . selected($c, $category, false) . '>' . esc_html($c) . '</option>';
            }

            $html .= '</select></label>';
        }

        return $html . '<button type="submit">' . esc_html__('Suchen', 'taxmod-shop') . '</button></form>';
    }

    private static function money(Money $money): string
    {
        return number_format_i18n($money->amount(), 2) . ' ' . ($money->currency === 'EUR' ? '€' : $money->currency);
    }
}
