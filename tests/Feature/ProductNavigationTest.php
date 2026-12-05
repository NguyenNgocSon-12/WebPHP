<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\StoreCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductNavigationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(StoreCatalogSeeder::class);
    }

    public function test_running_menu_returns_running_products_only(): void
    {
        $this->get($this->menuUrl('Chạy bộ'))->assertOk()
            ->assertViewHas('products', fn ($products) => $products->pluck('name')->all() === [
                'Giày chạy bộ Nike Air Zoom', 'Giày chạy bộ Puma Velocity',
            ]);
    }

    public function test_apparel_menu_uses_the_catalog_category(): void
    {
        $this->get($this->menuUrl('Trang phục'))->assertOk()
            ->assertViewHas('products', fn ($products) => $products->total() === 4
                && $products->pluck('category')->unique()->all() === ['Quần áo thể thao']);
    }

    public function test_new_arrivals_menu_orders_by_creation_date_then_id(): void
    {
        $oldestId = Product::query()->min('id');
        Product::query()->update(['created_at' => '2026-01-01 00:00:00']);
        Product::query()->whereKey($oldestId)->update(['created_at' => '2026-01-02 00:00:00']);
        $expectedIds = [$oldestId, 16, 15, 14, 13, 12, 11, 10, 9, 8, 7, 6];

        $response = $this->get($this->menuUrl('Hàng mới'))->assertOk()
            ->assertViewHas('products', fn ($products) => $products->pluck('id')->all() === $expectedIds);

        $nextPage = $response->viewData('products')->nextPageUrl();
        $this->assertStringContainsString('sort=newest', $nextPage);
        $this->get($nextPage)->assertOk()
            ->assertViewHas('products', fn ($products) => $products->pluck('id')->all() === [5, 4, 3, 2]);
    }

    public function test_only_the_selected_main_menu_item_is_active(): void
    {
        foreach (['Sản phẩm', 'Chạy bộ', 'Trang phục', 'Hàng mới'] as $label) {
            $html = $this->get($this->menuUrl($label))->assertOk()->getContent();
            $xpath = $this->xpath($html);
            $active = $xpath->query('//nav[@aria-label="Điều hướng chính"]//a[@aria-current="page"]');
            $this->assertCount(1, $active);
            $this->assertSame($label, trim($active->item(0)->textContent));
        }
    }

    private function menuUrl(string $label): string
    {
        $xpath = $this->xpath($this->get('/')->assertOk()->getContent());
        $link = $xpath->query('//nav[@aria-label="Điều hướng chính"]//a[normalize-space(.)="'.$label.'"]')->item(0);
        $this->assertNotNull($link);

        return $link->getAttribute('href');
    }

    private function xpath(string $html): \DOMXPath
    {
        $document = new \DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8">'.$html);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return new \DOMXPath($document);
    }
}
