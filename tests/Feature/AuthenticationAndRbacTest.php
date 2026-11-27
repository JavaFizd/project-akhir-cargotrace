<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Country;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Models\Watchlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationAndRbacTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $operator;

    private User $customerOne;

    private User $customerTwo;

    private Shipment $customerOneShipment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::query()->create([
            'name' => 'Admin Supervisor',
            'email' => 'admin@test.local',
            'password' => Hash::make('AdminPass123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->operator = User::query()->create([
            'name' => 'Logistics Staff',
            'email' => 'operator@test.local',
            'password' => Hash::make('OperatorPass123!'),
            'role' => User::ROLE_OPERATOR,
            'is_active' => true,
        ]);

        $this->customerOne = User::query()->create([
            'name' => 'PT Astra Buyer',
            'email' => 'astra@test.local',
            'password' => Hash::make('CustomerPass123!'),
            'role' => User::ROLE_CUSTOMER,
            'company_name' => 'PT Astra Komponen',
            'is_active' => true,
        ]);

        $this->customerTwo = User::query()->create([
            'name' => 'PT TechIndo Buyer',
            'email' => 'techindo@test.local',
            'password' => Hash::make('CustomerPass123!'),
            'role' => User::ROLE_CUSTOMER,
            'company_name' => 'PT TechIndo Elektronik',
            'is_active' => true,
        ]);

        $carrier = Carrier::query()->create([
            'code' => 'EGLV',
            'name' => 'Evergreen Marine',
            'mode' => 'SEA',
            'service_level' => 'Direct Express',
            'country_name' => 'Taiwan',
            'is_active' => true,
        ]);

        $origin = Location::query()->create([
            'code' => 'CNSHA',
            'name' => 'Port of Shanghai',
            'type' => 'PORT',
            'city' => 'Shanghai',
            'country_code' => 'CN',
            'country_name' => 'China',
            'latitude' => 31.23,
            'longitude' => 121.47,
            'timezone' => 'Asia/Shanghai',
        ]);

        $dest = Location::query()->create([
            'code' => 'IDTPP',
            'name' => 'Tanjung Priok',
            'type' => 'PORT',
            'city' => 'Jakarta',
            'country_code' => 'ID',
            'country_name' => 'Indonesia',
            'latitude' => -6.10,
            'longitude' => 106.88,
            'timezone' => 'Asia/Jakarta',
        ]);

        $this->customerOneShipment = Shipment::query()->create([
            'shipment_number' => 'CT-RBAC-0001',
            'customer_id' => $this->customerOne->id,
            'created_by' => $this->operator->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $dest->id,
            'current_location_id' => $origin->id,
            'current_location_name' => $origin->name,
            'cargo_type' => 'Automotive',
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'expected_departure' => now()->subDays(2),
            'expected_arrival' => now()->addDays(4),
            'estimated_arrival' => now()->addDays(4),
        ]);
    }

    public function test_unauthenticated_requests_are_rejected_appropriately(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/shipments')->assertRedirect('/login');

        $this->getJson('/api/shipments')
            ->assertStatus(401)
            ->assertJsonPath('success', false);
    }

    public function test_web_login_succeeds_for_valid_user_and_rejects_invalid_credentials(): void
    {
        $loginPage = $this->get('/login');
        $loginPage->assertStatus(200);
        // Ensure Sign In button contains clean text with no icon markup inside button
        $html = $loginPage->getContent();
        $this->assertMatchesRegularExpression('/id="login-submit-btn"[^>]*>\s*Sign In\s*<\/button>/', $html);

        $this->post('/login', [
            'email' => $this->customerOne->email,
            'password' => 'WrongPassword!',
        ])->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => $this->admin->email,
            'password' => 'AdminPass123!',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_api_register_login_and_logout_enforce_customer_role_and_revocation(): void
    {
        $reg = $this->postJson('/api/register', [
            'name' => 'New Importer',
            'email' => 'newimporter@test.local',
            'password' => 'SecretPass123!',
            'password_confirmation' => 'SecretPass123!',
            'role' => 'ADMIN', // attempt privilege escalation must be ignored
        ]);

        $reg->assertStatus(201)
            ->assertJsonPath('data.user.role', User::ROLE_CUSTOMER)
            ->assertJsonStructure(['data' => ['token', 'user']]);

        $login = $this->postJson('/api/login', [
            'email' => $this->operator->email,
            'password' => 'OperatorPass123!',
        ]);
        $login->assertStatus(200);
        $token = $login->json('data.token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/user')
            ->assertStatus(200)
            ->assertJsonPath('data.user.email', $this->operator->email);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/logout')
            ->assertStatus(200);
    }

    public function test_customer_cannot_view_other_customer_shipment_or_modify_shipments(): void
    {
        // Customer 2 tries accessing Customer 1 shipment on Web & API -> 403
        $this->actingAs($this->customerTwo)
            ->get('/shipments/'.$this->customerOneShipment->id)
            ->assertStatus(403);

        $this->actingAs($this->customerTwo, 'sanctum')
            ->getJson('/api/shipments/'.$this->customerOneShipment->id)
            ->assertStatus(403);

        // Customer 1 owns shipment -> 200
        $this->actingAs($this->customerOne)
            ->get('/shipments/'.$this->customerOneShipment->id)
            ->assertStatus(200);

        // Customer cannot access shipment creation or API write endpoints -> 403
        $this->actingAs($this->customerOne)
            ->get('/shipments/create')
            ->assertStatus(403);

        $this->actingAs($this->customerOne, 'sanctum')
            ->postJson('/api/shipments', [])
            ->assertStatus(403);

        $this->actingAs($this->customerOne, 'sanctum')
            ->deleteJson('/api/shipments/'.$this->customerOneShipment->id)
            ->assertStatus(403);
    }

    public function test_operator_is_blocked_from_admin_user_settings_and_audit_routes(): void
    {
        $this->actingAs($this->operator)
            ->get('/admin/users')
            ->assertStatus(403);

        $this->actingAs($this->operator)
            ->get('/admin/settings')
            ->assertStatus(403);

        $this->actingAs($this->operator)
            ->get('/admin/audit-logs')
            ->assertStatus(403);

        $this->actingAs($this->operator, 'sanctum')
            ->getJson('/api/admin/audit-logs')
            ->assertStatus(403);

        $this->actingAs($this->operator, 'sanctum')
            ->postJson('/api/carriers', [])
            ->assertStatus(403);

        // Admin can access all admin endpoints
        $this->actingAs($this->admin)
            ->get('/admin/users')
            ->assertStatus(200);

        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/admin/audit-logs')
            ->assertStatus(200);
    }

    public function test_user_cannot_delete_another_users_watchlist(): void
    {
        $country = Country::query()->create([
            'iso2' => 'DE',
            'iso3' => 'DEU',
            'name' => 'Germany',
            'region' => 'Europe',
            'currency_code' => 'EUR',
            'latitude' => 53.55,
            'longitude' => 9.99,
        ]);

        $watchlist = Watchlist::query()->create([
            'user_id' => $this->customerOne->id,
            'country_id' => $country->id,
            'notes' => 'Germany Corridor',
            'alert_threshold' => 60,
        ]);

        $this->actingAs($this->customerTwo, 'sanctum')
            ->deleteJson('/api/watchlists/'.$watchlist->id)
            ->assertStatus(403);

        $this->actingAs($this->customerOne, 'sanctum')
            ->deleteJson('/api/watchlists/'.$watchlist->id)
            ->assertStatus(200);
    }
}
