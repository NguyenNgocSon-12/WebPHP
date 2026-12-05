<?php

namespace Tests\Feature;

use App\Models\Account;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_customer_and_cart_then_requires_login(): void
    {
        $this->post('/register', [
            'name' => 'Nguyễn Văn An',
            'email' => 'an@example.com',
            'phone' => '0912345678',
            'password' => 'Khach@123',
            'password_confirmation' => 'Khach@123',
            'terms' => '1',
        ])->assertSessionHasNoErrors()
            ->assertRedirectToRoute('login')
            ->assertSessionHas('success');

        $this->assertGuest();
        $account = Account::query()->where('email', 'an@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('Khach@123', $account->mat_khau));
        $this->assertSame('Nguyễn Văn An', $account->customer->ho_ten);
        $this->assertNotNull($account->customer->cart);
        $this->get('/login')->assertOk();

        $this->post('/login', ['login' => 'an@example.com', 'password' => 'Khach@123'])
            ->assertRedirectToRoute('home');
        $this->assertAuthenticatedAs($account);
    }

    public function test_customer_login_redirects_to_home(): void
    {
        $account = Account::factory()->create();

        $this->post('/login', ['login' => $account->email, 'password' => 'password'])
            ->assertRedirectToRoute('home');

        $this->assertAuthenticatedAs($account);
        $this->get('/')->assertOk();
    }

    public function test_customer_login_goes_home_even_with_a_previously_requested_page(): void
    {
        $account = Account::factory()->create();

        $this->withSession(['url.intended' => route('profile.show')])
            ->post('/login', ['login' => $account->email, 'password' => 'password'])
            ->assertRedirectToRoute('home')
            ->assertSessionMissing('url.intended');

        $this->assertAuthenticatedAs($account);
    }

    public function test_admin_and_employee_login_still_redirect_to_dashboard(): void
    {
        foreach (['admin', 'nhan_vien'] as $role) {
            $account = Account::factory()->create(['loai_tai_khoan' => $role]);

            $this->post('/login', ['login' => $account->email, 'password' => 'password'])
                ->assertRedirectToRoute('admin.dashboard');
            $this->assertAuthenticatedAs($account);
            $this->post('/logout');
        }
    }

    public function test_incorrect_password_does_not_log_customer_in(): void
    {
        $account = Account::factory()->create();

        $this->from('/login')->post('/login', ['login' => $account->email, 'password' => 'wrong-password'])
            ->assertRedirectToRoute('login')
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }
}
