<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\CartItem;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Favorite;
use App\Models\Order;
use App\Services\AccountManagement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AccountManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['session.driver' => 'database', 'session.table' => 'phien_dang_nhap', 'session.connection' => null]);
    }

    private function admin(): Account
    {
        $admin = Account::factory()->admin()->create();
        Employee::factory()->create(['tai_khoan_id' => $admin->id]);
        $this->actingAs($admin);

        return $admin;
    }

    private function data(string $role = 'khach_hang'): array
    {
        return ['name' => 'Nguyễn Văn An', 'email' => 'new@example.com', 'phone' => '+84 912 345 678',
            'loai_tai_khoan' => $role, 'ma_nhan_vien' => $role === 'khach_hang' ? '' : 'NV-NEW',
            'chuc_vu' => 'Bán hàng', 'password' => 'Khach@123', 'password_confirmation' => 'Khach@123'];
    }

    public function test_guest_and_non_admins_cannot_access_any_account_management_action(): void
    {
        $target = Customer::factory()->create()->account;
        $url = '/admin/accounts/'.$target->id;
        $actions = [['GET', '/admin/accounts'], ['GET', '/admin/accounts/create'], ['POST', '/admin/accounts'],
            ['GET', $url], ['GET', $url.'/edit'], ['PUT', $url], ['PATCH', $url.'/status'],
            ['POST', $url.'/reset-password'], ['DELETE', $url]];
        foreach ($actions as [$method, $path]) {
            $this->call($method, $path)->assertRedirectToRoute('login');
        }
        foreach (['khach_hang', 'nhan_vien'] as $role) {
            $this->actingAs(Account::factory()->create(['loai_tai_khoan' => $role]));
            foreach ($actions as [$method, $path]) {
                $this->call($method, $path, $this->data())->assertForbidden();
            }
            $this->get('/')->assertDontSee('href="'.route('admin.accounts.index').'"', false);
            if ($role === 'nhan_vien') {
                $this->get('/admin')->assertOk()->assertDontSee('href="'.route('admin.accounts.index').'"', false);
            }
            $this->post('/logout');
        }
    }

    public static function roles(): array
    {
        return [['khach_hang'], ['nhan_vien'], ['admin']];
    }

    #[DataProvider('roles')]
    public function test_admin_can_create_every_role_with_the_correct_profile(string $role): void
    {
        $this->admin();
        $data = $this->data($role);
        $data['email'] = 'NEW@EXAMPLE.COM';
        $this->post('/admin/accounts', $data)->assertSessionHasNoErrors()->assertRedirect();
        $account = Account::query()->where('email', 'new@example.com')->firstOrFail();
        $this->assertSame($role, $account->loai_tai_khoan);
        $this->assertSame('hoat_dong', $account->trang_thai);
        $this->assertTrue(Hash::check('Khach@123', $account->mat_khau));
        $profile = $role === 'khach_hang' ? $account->customer : $account->employee;
        $this->assertSame('Nguyễn Văn An', $profile->ho_ten);
        $this->assertSame('0912345678', $profile->so_dien_thoai);
        $this->assertNotNull($role === 'khach_hang' ? $profile->cart : $profile->ma_nhan_vien);
        $this->get('/admin/accounts/'.$account->id)->assertOk()->assertDontSee($account->mat_khau);
        $this->get('/admin/accounts/'.$account->id.'/edit')->assertOk()->assertDontSee('value="Khach@123"', false);
    }

    public function test_list_search_filters_and_pagination(): void
    {
        $this->admin();
        Account::factory()->count(22)->create();
        $employee = Employee::factory()->create(['ho_ten' => 'Người cần tìm', 'so_dien_thoai' => '0901234567']);
        $this->get('/admin/accounts')->assertOk()->assertSee('href="'.route('admin.accounts.index').'"', false)
            ->assertViewHas('accounts', fn ($accounts) => $accounts->perPage() === 20);
        $this->get('/admin/accounts?q='.urlencode('+84 901 234 567').'&role=nhan_vien&status=hoat_dong')
            ->assertOk()->assertViewHas('accounts', fn ($accounts) => $accounts->total() === 1 && $accounts->first()->id === $employee->tai_khoan_id);
        $this->get('/admin/accounts?role=wrong')->assertRedirect('/admin/accounts')->assertSessionHasErrors('role');
        $this->get('/admin/accounts')->assertOk();
    }

    public function test_validation_is_inline_and_rejects_duplicates_across_both_profile_tables(): void
    {
        $this->admin();
        Employee::factory()->create(['so_dien_thoai' => '0912345678']);
        $data = $this->data();
        $data['password_confirmation'] = 'different';
        $count = Account::query()->count();
        $this->from('/admin/accounts/create')->post('/admin/accounts', $data)
            ->assertSessionHasErrors(['phone', 'password_confirmation']);
        $this->assertDatabaseCount('tai_khoan', $count);
        $this->get('/admin/accounts/create')->assertOk()->assertSee('data-error-for="phone"', false)
            ->assertSee('data-error-for="password_confirmation"', false);
    }

    public function test_customer_form_ignores_hidden_employee_fields_after_switching_role(): void
    {
        $admin = $this->admin();
        $data = $this->data();
        $data['ma_nhan_vien'] = $admin->employee->ma_nhan_vien;
        $this->post('/admin/accounts', $data)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('tai_khoan', ['email' => 'new@example.com', 'loai_tai_khoan' => 'khach_hang']);
    }

    public function test_employee_can_be_promoted_and_demoted_but_customer_role_cannot_change(): void
    {
        $this->admin();
        $employee = Employee::factory()->create();
        $data = $this->data('admin');
        unset($data['password'], $data['password_confirmation']);
        $this->put('/admin/accounts/'.$employee->tai_khoan_id, $data)->assertSessionHasNoErrors();
        $this->assertSame('admin', $employee->account->fresh()->loai_tai_khoan);
        $data['loai_tai_khoan'] = 'nhan_vien';
        $this->put('/admin/accounts/'.$employee->tai_khoan_id, $data)->assertSessionHasNoErrors();
        $this->assertSame('nhan_vien', $employee->account->fresh()->loai_tai_khoan);
        $customer = Customer::factory()->create();
        $data['email'] = 'other@example.com';
        $this->put('/admin/accounts/'.$customer->tai_khoan_id, $data)->assertSessionHasErrors('loai_tai_khoan');
        $this->assertSame('khach_hang', $customer->account->fresh()->loai_tai_khoan);
    }

    private function sessionRow(Account $account, string $id): void
    {
        DB::table('phien_dang_nhap')->insert(['id' => $id, 'user_id' => $account->id,
            'payload' => base64_encode(serialize([])), 'last_activity' => time()]);
    }

    public function test_password_reset_revokes_only_target_sessions_tokens_and_remember_token(): void
    {
        $admin = $this->admin();
        $target = Customer::factory()->create()->account;
        $target->forceFill(['ma_ghi_nho' => 'old-token'])->save();
        $this->sessionRow($target, 'target-session');
        $this->sessionRow($admin, 'admin-session');
        DB::table('dat_lai_mat_khau')->insert(['email' => $target->email, 'token' => 'old-reset-token', 'created_at' => now()]);
        $this->post('/admin/accounts/'.$target->id.'/reset-password', ['password' => 'NewPass@123', 'password_confirmation' => 'NewPass@123'])
            ->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('NewPass@123', $target->fresh()->mat_khau));
        $this->assertFalse(Hash::check('password', $target->fresh()->mat_khau));
        $this->assertNotSame('old-token', $target->fresh()->ma_ghi_nho);
        $this->assertDatabaseMissing('phien_dang_nhap', ['id' => 'target-session']);
        $this->assertDatabaseHas('phien_dang_nhap', ['id' => 'admin-session']);
        $this->assertDatabaseMissing('dat_lai_mat_khau', ['email' => $target->email]);
        $this->assertAuthenticatedAs($admin);
    }

    public function test_lock_unlock_and_password_reset_do_not_accidentally_unlock_an_account(): void
    {
        $this->admin();
        $target = Customer::factory()->create()->account;
        $this->sessionRow($target, 'target-session');
        $this->patch('/admin/accounts/'.$target->id.'/status', ['trang_thai' => 'khoa'])->assertSessionHasNoErrors();
        $this->assertSame('khoa', $target->fresh()->trang_thai);
        $this->assertDatabaseMissing('phien_dang_nhap', ['id' => 'target-session']);
        $this->post('/admin/accounts/'.$target->id.'/reset-password', ['password' => 'NewPass@123', 'password_confirmation' => 'NewPass@123'])
            ->assertSessionHasNoErrors();
        $this->assertSame('khoa', $target->fresh()->trang_thai);
        $this->patch('/admin/accounts/'.$target->id.'/status', ['trang_thai' => 'hoat_dong'])->assertSessionHasNoErrors();
        $this->assertSame('hoat_dong', $target->fresh()->trang_thai);
    }

    public function test_admin_cannot_lock_delete_reset_or_demote_self_but_can_edit_profile(): void
    {
        $admin = $this->admin();
        $url = '/admin/accounts/'.$admin->id;
        $this->patch($url.'/status', ['trang_thai' => 'khoa'])->assertSessionHasErrors('trang_thai');
        $this->delete($url)->assertSessionHasErrors('account');
        $this->post($url.'/reset-password', ['password' => 'NewPass@123', 'password_confirmation' => 'NewPass@123'])->assertSessionHasErrors('password');
        $data = $this->data('nhan_vien');
        unset($data['password'], $data['password_confirmation']);
        $data['email'] = $admin->email;
        $this->put($url, $data)->assertSessionHasErrors('loai_tai_khoan');
        $data['loai_tai_khoan'] = 'admin';
        $this->put($url, $data)->assertSessionHasNoErrors();
        $this->assertSame('Nguyễn Văn An', $admin->employee->fresh()->ho_ten);
        $this->assertSame('hoat_dong', $admin->fresh()->trang_thai);
    }

    public function test_deletion_cleans_profiles_cart_favorites_and_sessions_but_orders_block_it(): void
    {
        $this->admin();
        $customer = Customer::factory()->create();
        $cart = $customer->cart()->create();
        CartItem::factory()->create(['gio_hang_id' => $cart->id]);
        Favorite::factory()->create(['khach_hang_id' => $customer->id]);
        $this->sessionRow($customer->account, 'delete-session');
        $this->delete('/admin/accounts/'.$customer->tai_khoan_id)->assertRedirect('/admin/accounts')->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('tai_khoan', ['id' => $customer->tai_khoan_id]);
        $this->assertDatabaseMissing('khach_hang', ['id' => $customer->id]);
        $this->assertDatabaseMissing('gio_hang', ['id' => $cart->id]);
        $this->assertDatabaseMissing('chi_tiet_gio_hang', ['gio_hang_id' => $cart->id]);
        $this->assertDatabaseMissing('yeu_thich', ['khach_hang_id' => $customer->id]);
        $this->assertDatabaseMissing('phien_dang_nhap', ['id' => 'delete-session']);
        $order = Order::factory()->create(['trang_thai' => 'da_huy']);
        $this->delete('/admin/accounts/'.$order->customer->tai_khoan_id)->assertSessionHasErrors('account');
        $this->assertDatabaseHas('don_hang', ['id' => $order->id]);
    }

    public function test_unsupported_session_storage_does_not_change_password(): void
    {
        $this->admin();
        $target = Customer::factory()->create()->account;
        $hash = $target->mat_khau;
        config(['session.driver' => 'file']);
        $this->post('/admin/accounts/'.$target->id.'/reset-password', ['password' => 'NewPass@123', 'password_confirmation' => 'NewPass@123'])
            ->assertSessionHasErrors('account');
        $this->assertSame($hash, $target->fresh()->mat_khau);
    }

    public function test_public_signup_cannot_reuse_an_employee_phone(): void
    {
        Employee::factory()->create(['so_dien_thoai' => '0912345678']);
        $this->post('/register', [...$this->data(), 'terms' => '1'])->assertSessionHasErrors('phone');
        $this->assertDatabaseMissing('tai_khoan', ['email' => 'new@example.com']);
    }

    public function test_changing_email_removes_old_and_new_email_tokens_and_sessions(): void
    {
        $this->admin();
        $target = Customer::factory()->create();
        $oldEmail = $target->account->email;
        foreach ([$oldEmail, 'new@example.com'] as $email) {
            DB::table('dat_lai_mat_khau')->insert(['email' => $email, 'token' => 'old-token', 'created_at' => now()]);
        }
        $this->sessionRow($target->account, 'email-change-session');
        $data = $this->data();
        unset($data['password'], $data['password_confirmation']);
        $this->put('/admin/accounts/'.$target->tai_khoan_id, $data)->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('phien_dang_nhap', ['id' => 'email-change-session']);
        $this->assertDatabaseCount('dat_lai_mat_khau', 0);
    }

    public function test_profile_only_update_preserves_sessions_and_self_email_is_protected(): void
    {
        $admin = $this->admin();
        $target = Customer::factory()->create();
        $this->sessionRow($target->account, 'preserved-session');
        $data = $this->data();
        unset($data['password'], $data['password_confirmation']);
        $data['email'] = $target->account->email;
        $this->put('/admin/accounts/'.$target->tai_khoan_id, $data)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('phien_dang_nhap', ['id' => 'preserved-session']);
        $data['loai_tai_khoan'] = 'admin';
        $data['ma_nhan_vien'] = $admin->employee->ma_nhan_vien;
        $data['phone'] = $admin->employee->so_dien_thoai;
        $data['email'] = 'different@example.com';
        $this->put('/admin/accounts/'.$admin->id, $data)->assertSessionHasErrors('email');
        $this->assertNotSame('different@example.com', $admin->fresh()->email);
    }

    public function test_stale_admin_authorization_is_rechecked_inside_transaction(): void
    {
        $admin = $this->admin();
        $target = Customer::factory()->create()->account;
        // Mô phỏng quyền vừa bị đổi sau khi middleware đã lấy tài khoản vào phiên.
        DB::table('tai_khoan')->where('id', $admin->id)->update(['loai_tai_khoan' => 'nhan_vien']);
        $this->patch('/admin/accounts/'.$target->id.'/status', ['trang_thai' => 'khoa'])->assertForbidden();
        $this->assertSame('hoat_dong', $target->fresh()->trang_thai);
    }

    public function test_last_active_admin_guard_rejects_removal(): void
    {
        $admin = $this->admin();
        $this->expectException(ValidationException::class);
        DB::transaction(fn () => app(AccountManagement::class)->protectLastAdmin($admin, 'account'));
    }
}
