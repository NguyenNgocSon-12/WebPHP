<?php

namespace Tests\Feature;

use App\Models\Account;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ExpiredSessionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Bật kiểm tra CSRF thật vì Laravel thường bỏ qua khi chạy test.
        $this->app->bind(ValidateCsrfToken::class, fn ($app) => new class($app, $app['encrypter']) extends ValidateCsrfToken
        {
            protected function runningUnitTests(): bool
            {
                return false;
            }
        });
    }

    public static function expiredForms(): array
    {
        return [['/logout'], ['/checkout'], ['/login']];
    }

    #[DataProvider('expiredForms')]
    public function test_expired_web_form_redirects_to_login_without_processing_the_action(string $url): void
    {
        $this->withSession(['_token' => 'current-token'])
            ->post($url, ['_token' => 'expired-token', 'password' => 'secret-password'])
            ->assertRedirectToRoute('login')
            ->assertSessionHasErrors(['login' => 'Phiên làm việc đã hết hạn. Vui lòng đăng nhập lại.'])
            ->assertSessionMissing('_old_input.password');

        $this->assertGuest();
        $this->assertDatabaseCount('don_hang', 0);
        $this->get('/login')->assertOk()->assertSee('Phiên làm việc đã hết hạn. Vui lòng đăng nhập lại.');
    }

    public function test_json_request_keeps_the_419_response(): void
    {
        $this->withSession(['_token' => 'current-token'])
            ->postJson('/logout', ['_token' => 'expired-token'])
            ->assertStatus(419);
    }

    public function test_invalid_token_does_not_log_out_an_active_session(): void
    {
        $account = Account::factory()->create();

        $this->actingAs($account)->withSession(['_token' => 'current-token'])
            ->post('/logout', ['_token' => 'invalid-token'])->assertStatus(419);

        $this->assertAuthenticatedAs($account);
    }

    public function test_valid_logout_still_logs_out_and_returns_home(): void
    {
        $this->actingAs(Account::factory()->create())->withSession(['_token' => 'current-token'])
            ->post('/logout', ['_token' => 'current-token'])->assertRedirectToRoute('home');

        $this->assertGuest();
    }

    public function test_unrelated_419_error_is_not_redirected(): void
    {
        Route::middleware('web')->post('/test-419', fn () => abort(419));

        $this->withSession(['_token' => 'current-token'])
            ->post('/test-419', ['_token' => 'current-token'])->assertStatus(419);
    }
}
