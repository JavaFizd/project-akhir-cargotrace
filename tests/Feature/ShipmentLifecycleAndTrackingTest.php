<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShipmentLifecycleAndTrackingTest extends TestCase
{
    use RefreshDatabase;

    private User $operator;

    private User $customer;

    private Carrier $carrier;

    private Location $origin;

    private Location $sortingHub;

    private Location $destination;

    protected function setUp(): void
    {
        parent::setUp();

        $this->operator = User::query()->create([
            'name' => 'Budi Santoso',
            'email' => 'ops@cargotrace.test',
            'password' => 'OperatorPass123!',
            'role' => User::ROLE_OPERATOR,
            'is_active' => true,
        ]);

        $this->customer = User::query()->create([
            'name' => 'Andi Wijaya',
            'email' => 'customer@astra.test',
            'password' => 'CustomerPass123!',
            'role' => User::ROLE_CUSTOMER,
            'company_name' => 'PT Astra Komponen',
            'is_active' => true,
        ]);

        $this->carrier = Carrier::query()->create([
            'code' => 'MAEU',
            'name' => 'Maersk Line',
            'mode' => 'SEA',
            'service_level' => 'Ocean Express',
            'country_name' => 'Denmark',
            'is_active' => true,
        ]);

        $this->origin = Location::query()->create([
            'code' => 'DEHAM',
            'name' => 'Port of Hamburg Terminal',
            'type' => 'PORT',
            'city' => 'Hamburg',
            'country_code' => 'DE',
            'country_name' => 'Germany',
            'latitude' => 53.54,
            'longitude' => 9.99,
            'timezone' => 'Europe/Berlin',
        ]);

        $this->sortingHub = Location::query()->create([
            'code' => 'SGSIN',
            'name' => 'Port of Singapore Transshipment',
            'type' => 'PORT',
            'city' => 'Singapore',
            'country_code' => 'SG',
            'country_name' => 'Singapore',
            'latitude' => 1.26,
            'longitude' => 103.82,
            'timezone' => 'Asia/Singapore',
        ]);

        $this->destination = Location::query()->create([
            'code' => 'IDTPP',
            'name' => 'Tanjung Priok Terminal',
            'type' => 'PORT',
            'city' => 'Jakarta',
            'country_code' => 'ID',
            'country_name' => 'Indonesia',
            'latitude' => -6.10,
            'longitude' => 106.88,
            'timezone' => 'Asia/Jakarta',
        ]);
    }

    public function test_shipment_creation_validation_and_crud_via_api(): void
    {
        // Invalid: identical origin and destination + missing cargo_type -> 422
        $invalid = $this->actingAs($this->operator, 'sanctum')->postJson('/api/shipments', [
            'customer_id' => $this->customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_location_id' => $this->origin->id,
            'destination_location_id' => $this->origin->id,
            'weight_kg' => 1000,
            'volume_cbm' => 5,
            'expected_departure' => now()->addDay()->toIso8601String(),
            'expected_arrival' => now()->addDays(10)->toIso8601String(),
        ]);

        $invalid->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['errors' => ['destination_location_id', 'cargo_type']]);

        // Valid creation
        $created = $this->actingAs($this->operator, 'sanctum')->postJson('/api/shipments', [
            'shipment_number' => 'CT-LIFE-100',
            'customer_id' => $this->customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_location_id' => $this->origin->id,
            'destination_location_id' => $this->destination->id,
            'cargo_type' => 'Industrial Robotics',
            'weight_kg' => 5200,
            'volume_cbm' => 22.4,
            'expected_departure' => now()->addHours(2)->toIso8601String(),
            'expected_arrival' => now()->addDays(12)->toIso8601String(),
            'estimated_arrival' => now()->addDays(12)->addHours(15)->toIso8601String(),
            'items' => [
                ['name' => 'Servo Motor', 'sku' => 'SRV-01', 'quantity' => 10, 'unit' => 'BOX', 'unit_value_usd' => 900],
            ],
        ]);

        $created->assertStatus(201)
            ->assertJsonPath('data.current_status', Shipment::STATUS_CREATED)
            ->assertJsonPath('data.is_delayed', true)
            ->assertJsonPath('data.delay_hours', 15)
            ->assertJsonPath('data.delay_severity', 'MEDIUM');

        $shipmentId = $created->json('data.id');
        $this->assertDatabaseHas('tracking_events', [
            'shipment_id' => $shipmentId,
            'status_snapshot' => Shipment::STATUS_CREATED,
        ]);
        $this->assertGreaterThan(0, AuditLog::query()->where('action', 'SHIPMENT_CREATED')->count());
    }

    public function test_strict_lifecycle_state_machine_prevents_invalid_or_terminal_transitions(): void
    {
        $shipment = Shipment::query()->create([
            'shipment_number' => 'CT-FSM-200',
            'customer_id' => $this->customer->id,
            'created_by' => $this->operator->id,
            'carrier_id' => $this->carrier->id,
            'origin_location_id' => $this->origin->id,
            'destination_location_id' => $this->destination->id,
            'current_location_id' => $this->origin->id,
            'current_location_name' => $this->origin->name,
            'cargo_type' => 'Electronics',
            'current_status' => Shipment::STATUS_CREATED,
            'expected_departure' => now()->addHour(),
            'expected_arrival' => now()->addDays(5),
            'estimated_arrival' => now()->addDays(5),
        ]);

        // Skip CREATED -> IN_TRANSIT must fail with 422
        $this->actingAs($this->operator, 'sanctum')
            ->patchJson("/api/shipments/{$shipment->id}/status", ['status' => Shipment::STATUS_IN_TRANSIT])
            ->assertStatus(422)
            ->assertJsonPath('success', false);

        // Sequential transitions CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> DELIVERED succeed
        foreach ([Shipment::STATUS_BOOKED, Shipment::STATUS_PICKED_UP, Shipment::STATUS_IN_TRANSIT, Shipment::STATUS_DELIVERED] as $nextStatus) {
            $this->actingAs($this->operator, 'sanctum')
                ->patchJson("/api/shipments/{$shipment->id}/status", ['status' => $nextStatus])
                ->assertStatus(200)
                ->assertJsonPath('data.current_status', $nextStatus);
        }

        // Reverting terminal DELIVERED back to BOOKED must fail with 422
        $this->actingAs($this->operator, 'sanctum')
            ->patchJson("/api/shipments/{$shipment->id}/status", ['status' => Shipment::STATUS_BOOKED])
            ->assertStatus(422);
    }

    public function test_append_only_chronological_tracking_and_exception_lifecycle(): void
    {
        $shipment = Shipment::query()->create([
            'shipment_number' => 'CT-TRK-300',
            'customer_id' => $this->customer->id,
            'created_by' => $this->operator->id,
            'carrier_id' => $this->carrier->id,
            'origin_location_id' => $this->origin->id,
            'destination_location_id' => $this->destination->id,
            'current_location_id' => $this->origin->id,
            'current_location_name' => $this->origin->name,
            'cargo_type' => 'Pharma',
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'expected_departure' => now()->subDays(5),
            'expected_arrival' => now()->addDays(3),
            'estimated_arrival' => now()->addDays(3),
        ]);

        $t1 = now()->subHours(10);
        $this->actingAs($this->operator, 'sanctum')
            ->postJson("/api/shipments/{$shipment->id}/tracking", [
                'location_id' => $this->sortingHub->id,
                'transport_mode' => 'SEA',
                'vehicle_info' => 'MV Maersk Elba V.204',
                'description' => 'Vessel berthed for transshipment.',
                'event_time' => $t1->toIso8601String(),
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.transport_mode', 'SEA');

        // Backdated timestamp before latest event -> 422
        $this->actingAs($this->operator, 'sanctum')
            ->postJson("/api/shipments/{$shipment->id}/tracking", [
                'location_id' => $this->origin->id,
                'transport_mode' => 'LAND',
                'description' => 'Out-of-order retrospective event attempt.',
                'event_time' => $t1->copy()->subHours(5)->toIso8601String(),
            ])
            ->assertStatus(422);

        $this->assertSame($this->sortingHub->name, $shipment->fresh()->current_location_name);

        // Report exception + update OPEN -> RESOLVED
        $excRes = $this->actingAs($this->operator, 'sanctum')
            ->postJson("/api/shipments/{$shipment->id}/exceptions", [
                'exception_type' => 'PORT_CONGESTION',
                'severity' => 'HIGH',
                'title' => 'Berth Congestion in Singapore',
                'description' => 'Crane berth delayed by 16 hours.',
                'revised_estimated_arrival' => $shipment->expected_arrival->copy()->addHours(16)->toIso8601String(),
            ]);

        $excRes->assertStatus(201)
            ->assertJsonPath('data.status', 'OPEN');

        $exceptionId = $excRes->json('data.id');
        $this->assertTrue($shipment->fresh()->is_delayed);

        $this->actingAs($this->operator, 'sanctum')
            ->patchJson("/api/exceptions/{$exceptionId}", [
                'status' => 'RESOLVED',
                'resolution_notes' => 'Feeder vessel berthed and departed cleanly.',
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.status', 'RESOLVED');

        // Backwards transition from RESOLVED -> OPEN blocked (422)
        $this->actingAs($this->operator, 'sanctum')
            ->patchJson("/api/exceptions/{$exceptionId}", [
                'status' => 'OPEN',
            ])
            ->assertStatus(422);
    }
}
