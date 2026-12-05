<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\CartItem;
use App\Models\Customer;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ValidationFeedbackTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        app()->setLocale('vi');
    }

    public function test_registration_shows_confirmation_error_below_confirmation_input(): void
    {
        $this->from('/register')->post('/register', [
            'name' => str_repeat('a', 151), 'email' => 'an@example.com', 'phone' => '0912345678',
            'password' => 'Khach@123', 'password_confirmation' => 'different', 'terms' => '1',
        ])->assertSessionHasErrors(['name', 'password_confirmation']);

        $html = $this->get('/register')->assertOk()->getContent();
        $this->assertFieldError($html, 'password_confirmation', 'Xác nhận mật khẩu không khớp.');
        $this->assertFieldError($html, 'name', 'Họ và tên không được dài quá 150 ký tự.');
        $this->assertDatabaseCount('tai_khoan', 0);
    }

    public function test_reset_password_shows_confirmation_error_at_the_correct_input(): void
    {
        $this->from('/reset-password/demo')->post('/reset-password', [
            'token' => 'demo', 'email' => 'an@example.com',
            'password' => 'Khach@123', 'password_confirmation' => 'different',
        ])->assertSessionHasErrors('password_confirmation');

        $this->assertFieldError($this->get('/reset-password/demo')->assertOk()->getContent(),
            'password_confirmation', 'Xác nhận mật khẩu không khớp.');
    }

    public function test_checkout_shows_each_invalid_field_without_creating_an_order(): void
    {
        $customer = Customer::factory()->create();
        CartItem::factory()->create(['gio_hang_id' => $customer->cart()->create()->id]);
        $this->actingAs($customer->account)->from('/checkout')->post('/checkout', [
            'name' => '', 'phone' => 'abc', 'address' => '', 'note' => str_repeat('a', 1001), 'payment' => 'invalid',
        ])->assertSessionHasErrors(['name', 'phone', 'address', 'note', 'payment']);

        $html = $this->get('/checkout')->assertOk()->getContent();
        foreach (['name', 'phone', 'address', 'note', 'payment'] as $field) {
            $this->assertFieldError($html, $field);
        }
        $this->assertDatabaseCount('don_hang', 0);
    }

    public static function adminForms(): array
    {
        return [
            'brand' => ['/admin/brands', '/admin/brands', ['ten_thuong_hieu']],
            'category' => ['/admin/categories', '/admin/categories', ['ten_danh_muc']],
            'product' => ['/admin/products', '/admin/products/create', ['ten_san_pham', 'danh_muc_id', 'trang_thai']],
            'variant' => ['/admin/variants', '/admin/variants/create', ['san_pham_id', 'sku', 'gia', 'so_luong']],
        ];
    }

    #[DataProvider('adminForms')]
    public function test_admin_forms_show_errors_at_their_fields(string $postUrl, string $formUrl, array $fields): void
    {
        $this->actingAs(Account::factory()->admin()->create())->from($formUrl)->post($postUrl, [])
            ->assertSessionHasErrors($fields);
        $html = $this->get($formUrl)->assertOk()->getContent();
        foreach ($fields as $field) {
            $this->assertFieldError($html, $field);
        }
    }

    public function test_order_status_error_is_below_status_select(): void
    {
        $order = Order::factory()->create();
        $url = '/admin/orders/'.$order->id;
        $this->actingAs(Account::factory()->admin()->create())->from($url)->put($url, ['trang_thai' => 'invalid'])
            ->assertSessionHasErrors('trang_thai');
        $this->assertFieldError($this->get($url)->assertOk()->getContent(), 'trang_thai', 'Trạng thái đã chọn không hợp lệ.');
    }

    public function test_cart_quantity_error_only_appears_on_the_submitted_row(): void
    {
        $customer = Customer::factory()->create();
        $cart = $customer->cart()->create();
        $items = CartItem::factory()->count(2)->create(['gio_hang_id' => $cart->id]);
        $url = '/cart/items/'.$items[1]->id;
        $this->actingAs($customer->account)->from('/cart')->patch($url, ['quantity' => 0])
            ->assertSessionHasErrors('quantity', null, 'cartItem'.$items[1]->id);

        $html = $this->get('/cart')->assertOk()->getContent();
        $xpath = $this->xpath($html);
        $errors = $xpath->query('//p[@data-error-for="quantity"]');
        $this->assertCount(1, $errors);
        $this->assertStringEndsWith($url, $errors->item(0)->parentNode->getAttribute('action'));
        $this->assertSame(0, (int) $xpath->query('//form[contains(@action,"'.$url.'")]//input[@name="quantity"]')->item(0)->getAttribute('value'));
    }

    public function test_product_quantity_error_is_shown_below_quantity_control(): void
    {
        $customer = Customer::factory()->create();
        $variant = ProductVariant::factory()->create(['so_luong' => 5]);
        $url = '/products/'.$variant->product->slug;
        $this->actingAs($customer->account)->from($url)->post('/cart/items', [
            'variant_id' => $variant->id, 'quantity' => 0,
        ])->assertSessionHasErrors('quantity');
        $this->assertFieldError($this->get($url)->assertOk()->getContent(), 'quantity', 'Số lượng phải ít nhất là 1.');
    }

    public function test_invalid_catalog_filters_redirect_to_clean_url_and_show_errors(): void
    {
        $this->get('/products?max_price=-1&sort=invalid')
            ->assertRedirectToRoute('products.index')->assertSessionHasErrors(['max_price', 'sort']);
        $html = $this->get('/products')->assertOk()->getContent();
        $this->assertFieldError($html, 'max_price', 'Giá tối đa phải ít nhất là 0.');
        $this->assertFieldError($html, 'sort');
    }

    public function test_product_optional_fields_and_image_have_inline_errors(): void
    {
        $this->actingAs(Account::factory()->admin()->create())->from('/admin/products/create')
            ->post('/admin/products', [
                'ten_san_pham' => str_repeat('a', 256),
                'danh_muc_id' => 999, 'thuong_hieu_id' => 999, 'trang_thai' => 'invalid',
                'mo_ta' => str_repeat('a', 5001),
                'hinh_anh' => UploadedFile::fake()->create('document.pdf', 10, 'application/pdf'),
            ])->assertSessionHasErrors(['ten_san_pham', 'danh_muc_id', 'thuong_hieu_id', 'trang_thai', 'mo_ta', 'hinh_anh']);

        $html = $this->get('/admin/products/create')->assertOk()->getContent();
        foreach (['ten_san_pham', 'danh_muc_id', 'thuong_hieu_id', 'trang_thai', 'mo_ta', 'hinh_anh'] as $field) {
            $this->assertFieldError($html, $field);
        }
        $this->assertDatabaseCount('san_pham', 0);
    }

    public function test_variant_limits_are_validated_and_shown_at_each_input(): void
    {
        $this->actingAs(Account::factory()->admin()->create())->from('/admin/variants/create')
            ->post('/admin/variants', [
                'san_pham_id' => 999, 'sku' => str_repeat('a', 101), 'gia' => -1,
                'kich_thuoc' => str_repeat('a', 31), 'mau_sac' => str_repeat('a', 51), 'so_luong' => -1,
            ])->assertSessionHasErrors(['san_pham_id', 'sku', 'gia', 'kich_thuoc', 'mau_sac', 'so_luong']);

        $html = $this->get('/admin/variants/create')->assertOk()->getContent();
        foreach (['san_pham_id', 'sku', 'gia', 'kich_thuoc', 'mau_sac', 'so_luong'] as $field) {
            $this->assertFieldError($html, $field);
        }
    }

    public function test_stock_error_stays_on_the_correct_cart_row(): void
    {
        $customer = Customer::factory()->create();
        $variant = ProductVariant::factory()->create(['so_luong' => 2]);
        $item = CartItem::factory()->create([
            'gio_hang_id' => $customer->cart()->create()->id, 'bien_the_id' => $variant->id, 'so_luong' => 1,
        ]);
        $this->actingAs($customer->account)->from('/cart')->patch('/cart/items/'.$item->id, ['quantity' => 3])
            ->assertSessionHasErrors(['quantity' => 'Chỉ còn 2 sản phẩm trong kho.'], null, 'cartItem'.$item->id);
        $this->assertFieldError($this->get('/cart')->assertOk()->getContent(), 'quantity', 'Chỉ còn 2 sản phẩm trong kho.');
        $this->assertSame(1, $item->fresh()->so_luong);
    }

    public function test_malformed_filter_types_do_not_break_the_redirected_page(): void
    {
        $this->get('/products?'.http_build_query(['q' => ['abc'], 'max_price' => ['abc'], 'categories' => 'abc', 'brands' => ['missing']]))
            ->assertRedirectToRoute('products.index')->assertSessionHasErrors(['q', 'max_price', 'categories', 'brands.0']);
        $this->get('/products')->assertOk()->assertSee('Từ khóa tìm kiếm phải là chuỗi ký tự.');
    }

    public function test_admin_product_search_validates_long_keywords(): void
    {
        $this->actingAs(Account::factory()->admin()->create())->get('/admin/products?q='.str_repeat('a', 192))
            ->assertRedirectToRoute('admin.products.index')->assertSessionHasErrors('q');
        $this->assertFieldError($this->get('/admin/products')->assertOk()->getContent(), 'q',
            'Từ khóa tìm kiếm không được dài quá 191 ký tự.');
    }

    private function assertFieldError(string $html, string $field, ?string $message = null): void
    {
        $xpath = $this->xpath($html);
        $error = $xpath->query('//p[@data-error-for="'.$field.'"]')->item(0);
        $this->assertNotNull($error, 'Thiếu lỗi dưới ô '.$field);
        $this->assertNotSame('', trim($error->textContent));
        $this->assertGreaterThan(0, $xpath->query('//p[@data-error-for="'.$field.'"]/preceding::*[@name="'.$field.'"]')->length);
        if ($message !== null) {
            $this->assertSame($message, trim($error->textContent));
        }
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
