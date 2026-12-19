<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\PersonalAccessToken;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class AdminMobileTokenTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_issue_and_use_a_device_token(): void
    {
        $admin = User::factory()->create();

        $response = $this->postJson('/api/admin/token', [
            'email' => $admin->email,
            'password' => 'password',
            'device_name' => 'Android phone',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonPath('data.device_name', 'Android phone')
            ->assertJsonPath('data.admin.id', $admin->id);

        $plainTextToken = $response->json('data.token');
        $this->assertNotEmpty($plainTextToken);

        $this->withToken($plainTextToken)
            ->getJson('/api/admin/profile')
            ->assertOk()
            ->assertJsonPath('id', $admin->id);

        $token = PersonalAccessToken::query()->firstOrFail();
        $this->assertSame('mobile:Android phone', $token->name);
        $this->assertNotNull($token->expires_at);
        $this->assertTrue($token->expires_at->isSameDay(now()->addDays(30)));
    }

    public function test_mobile_token_login_validates_device_name_and_credentials(): void
    {
        $admin = User::factory()->create();

        $this->postJson('/api/admin/token', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('device_name');

        $this->postJson('/api/admin/token', [
            'email' => $admin->email,
            'password' => 'wrong-password',
            'device_name' => 'Android phone',
        ])->assertUnauthorized()
            ->assertJsonPath('success', false);
    }

    public function test_mobile_token_expires_after_its_configured_lifetime(): void
    {
        $admin = User::factory()->create();
        $token = $this->issueToken($admin, 'Android phone');

        $this->travel(31)->days();

        $this->withToken($token)
            ->getJson('/api/admin/profile')
            ->assertUnauthorized();
    }

    public function test_existing_browser_login_still_uses_the_session_flow(): void
    {
        config(['auth.is_httponly' => true]);
        $admin = User::factory()->create();

        $this->withHeader('Origin', 'http://localhost')
            ->postJson('/api/admin/login', [
                'email' => $admin->email,
                'password' => 'password',
            ])
            ->assertOk()
            ->assertJsonPath('data.admin.id', $admin->id)
            ->assertJsonMissingPath('data.token');
    }

    public function test_a_device_can_revoke_its_own_token_without_revoking_another_device(): void
    {
        $admin = User::factory()->create();
        $firstToken = $this->issueToken($admin, 'Android phone');
        $secondToken = $this->issueToken($admin, 'iPad');

        $this->withToken($firstToken)
            ->deleteJson('/api/admin/token')
            ->assertOk()
            ->assertJsonPath('success', true);

        Auth::forgetGuards();
        $this->withToken($firstToken)
            ->getJson('/api/admin/profile')
            ->assertUnauthorized();

        Auth::forgetGuards();
        $this->withToken($secondToken)
            ->getJson('/api/admin/profile')
            ->assertOk()
            ->assertJsonPath('id', $admin->id);
    }

    public function test_mobile_token_keeps_existing_route_permissions_enforced(): void
    {
        $admin = User::factory()->create();
        $token = $this->issueToken($admin, 'Android phone');

        $this->withToken($token)
            ->getJson('/api/products')
            ->assertForbidden();

        $admin->givePermissionTo(Permission::findOrCreate('view-products', 'user'));

        $this->withToken($token)
            ->getJson('/api/products')
            ->assertOk();
    }

    public function test_cors_preflight_accepts_configured_origins_and_rejects_others(): void
    {
        config(['cors.allowed_origins' => ['https://mobile.example.com']]);

        $allowed = $this->call('OPTIONS', '/api/admin/token', server: [
            'HTTP_ORIGIN' => 'https://mobile.example.com',
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'POST',
            'HTTP_ACCESS_CONTROL_REQUEST_HEADERS' => 'content-type,authorization',
        ]);

        $allowed->assertNoContent()
            ->assertHeader('access-control-allow-origin', 'https://mobile.example.com');

        $blocked = $this->call('OPTIONS', '/api/admin/token', server: [
            'HTTP_ORIGIN' => 'https://unlisted.example.com',
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'POST',
            'HTTP_ACCESS_CONTROL_REQUEST_HEADERS' => 'content-type,authorization',
        ]);

        $this->assertNotSame('https://unlisted.example.com', $blocked->headers->get('access-control-allow-origin'), json_encode($blocked->headers->all()));
    }

    private function issueToken(User $admin, string $deviceName): string
    {
        $response = $this->postJson('/api/admin/token', [
            'email' => $admin->email,
            'password' => 'password',
            'device_name' => $deviceName,
        ]);

        $response->assertOk();

        return $response->json('data.token');
    }
}
