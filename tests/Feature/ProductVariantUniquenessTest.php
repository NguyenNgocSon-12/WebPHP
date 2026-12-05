<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProductVariantUniquenessTest extends TestCase
{
    use RefreshDatabase;

    public static function variantCombinations(): array
    {
        return [['', ''], ['M', ''], ['', 'Đen'], ['M', 'Đen']];
    }

    #[DataProvider('variantCombinations')]
    public function test_variant_combination_is_validated_before_database_insert(string $size, string $color): void
    {
        $product = Product::factory()->create();
        $this->actingAs(Account::factory()->admin()->create());
        $data = ['san_pham_id' => $product->id, 'sku' => 'FIRST', 'kich_thuoc' => $size, 'mau_sac' => $color, 'gia' => 100000, 'so_luong' => 1];
        $this->post('/admin/variants', $data)->assertSessionHasNoErrors();
        $data['sku'] = 'SECOND';

        $this->from('/admin/variants/create')->post('/admin/variants', $data)
            ->assertRedirect('/admin/variants/create')->assertSessionHasErrors('mau_sac');
        $this->assertDatabaseCount('bien_the_san_pham', 1);
    }

    public function test_variant_edit_ignores_itself_but_rejects_another_matching_variant(): void
    {
        $variant = ProductVariant::factory()->create(['kich_thuoc' => '', 'mau_sac' => '']);
        $other = ProductVariant::factory()->create(['san_pham_id' => $variant->san_pham_id, 'kich_thuoc' => 'M', 'mau_sac' => 'Đen']);
        $this->actingAs(Account::factory()->admin()->create());
        $data = ['san_pham_id' => $variant->san_pham_id, 'sku' => $variant->sku, 'kich_thuoc' => '', 'mau_sac' => '', 'gia' => 100000, 'so_luong' => 1];
        $this->put('/admin/variants/'.$variant->id, $data)->assertSessionHasNoErrors();
        $data['sku'] = $other->sku;
        $this->from('/admin/variants/'.$other->id.'/edit')->put('/admin/variants/'.$other->id, $data)
            ->assertSessionHasErrors('mau_sac');
        $this->assertSame('M', $other->fresh()->kich_thuoc);
    }
}
