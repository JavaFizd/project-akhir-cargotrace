<?php

namespace Tests\Unit;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Setting;
use App\Models\Shipment;
use App\Models\User;
use App\Services\EtaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EtaServiceTest extends TestCase
{
    use RefreshDatabase;

    private EtaService $etaService;

    private User $customer;

    private User $operator;

    private Carrier $carrier;

    private Location $origin;

    private Location $destination;

    protected function setUp(): void
    {
        parent::setUp();

        $this->etaService = app(EtaService::class);

        $this->customer = User::query()->create([
            'name' => 'Importer One',
            'email' => 'importer@example.com',
            'password' => 'Password123!',
            'role' => User::ROLE_CUSTOMER,
            'is_active' => true,
        ]);

        $this->operator = User::query()->create([
            'name' => 'Ops Staff',
            'email' => 'ops@example.com',
            'password' => 'Password123!',
            'role' => User::ROLE_OPERATOR,
            'is_active' => true,
        ]);

        $this->carrier = Carrier::query()->create([
            'code' => 'MAEU',
            'name' => 'Maersk Line',
            'mode' => 'SEA',
            'service_level' => 'Priority Ocean',
            'country_name' => 'Denmark',
            'is_active' => true,
        ]);

        $this->origin = Location::query()->create([
            'code' => 'DEHAM',
            'name' => 'Port of Hamburg',
            'type' => 'PORT',
            'city' => 'Hamburg',
            'country_code' => 'DE',
            'country_name' => 'Germany',
            'latitude' => 53.54,
            'longitude' => 9.99,
            'timezone' => 'Europe/Berlin',
            'is_active' => true,
        ]);

        $this->destination = Location::query()->create([
            'code' => 'IDTPP',
            'name' => 'Tanjung Priok',
            'type' => 'PORT',
            'city' => 'Jakarta',
            'country_code' => 'ID',
            'country_name' => 'Indonesia',
            'latitude' => -6.10,
            'longitude' => 106.88,
            'timezone' => 'Asia/Jakarta',
            'is_active' => true,
        ]);
    }

    public function test_on_time_shipment_is_not_flagged_delayed(): void
    {
        $expected = now()->addDays(5);
        $shipment = $this->makeShipment([
            'expected_arrival' => $expected,
            'estimated_arrival' => $expected->copy()->subHours(2),
        ]);

        $result = $this->etaService->evaluate($shipment);

        $this->assertFalse($result['is_delayed']);
        $this->assertSame(0, $result['delay_hours']);
        $this->assertNull($result['delay_severity']);
        $this->assertFalse($result['exceeds_threshold']);
    }

    public function test_deterministic_low_medium_high_severity_bands(): void
    {
        $expected = now()->addDays(5);

        $lowShipment = $this->makeShipment([
            'shipment_number' => 'CT-UNIT-LOW',
            'expected_arrival' => $expected,
            'estimated_arrival' => $expected->copy()->addHours(4),
        ]);
        $lowResult = $this->etaService->evaluate($lowShipment);
        $this->assertTrue($lowResult['is_delayed']);
        $this->assertSame(4, $lowResult['delay_hours']);
        $this->assertSame('LOW', $lowResult['delay_severity']);
        $this->assertFalse($lowResult['exceeds_threshold']);

        $mediumShipment = $this->makeShipment([
            'shipment_number' => 'CT-UNIT-MED',
            'expected_arrival' => $expected,
            'estimated_arrival' => $expected->copy()->addHours(15),
        ]);
        $mediumResult = $this->etaService->evaluate($mediumShipment);
        $this->assertTrue($mediumResult['is_delayed']);
        $this->assertSame(15, $mediumResult['delay_hours']);
        $this->assertSame('MEDIUM', $mediumResult['delay_severity']);
        $this->assertTrue($mediumResult['exceeds_threshold']);

        $highShipment = $this->makeShipment([
            'shipment_number' => 'CT-UNIT-HIGH',
            'expected_arrival' => $expected,
            'estimated_arrival' => $expected->copy()->addHours(30),
        ]);
        $highResult = $this->etaService->evaluate($highShipment);
        $this->assertTrue($highResult['is_delayed']);
        $this->assertSame(30, $highResult['delay_hours']);
        $this->assertSame('HIGH', $highResult['delay_severity']);
        $this->assertTrue($highResult['exceeds_threshold']);
    }

    public function test_configurable_delay_threshold_applies_from_settings_and_shipment(): void
    {
        Setting::setValue('delay_threshold_hours', 24, $this->operator->id);

        $expected = now()->addDays(4);
        $shipment = $this->makeShipment([
            'shipment_number' => 'CT-UNIT-THRESH',
            'expected_arrival' => $expected,
            'estimated_arrival' => $expected->copy()->addHours(18),
            'delay_threshold_hours' => null,
        ]);

        $eval = $this->etaService->evaluate($shipment);
        $this->assertSame(24, $eval['threshold_hours']);
        $this->assertFalse($eval['exceeds_threshold']);

        $shipment->delay_threshold_hours = 12;
        $evalOverride = $this->etaService->evaluate($shipment);
        $this->assertSame(12, $evalOverride['threshold_hours']);
        $this->assertTrue($evalOverride['exceeds_threshold']);
    }

    public function test_delivered_shipment_evaluates_against_actual_arrival(): void
    {
        $expected = now()->subDays(2);
        $shipment = $this->makeShipment([
            'shipment_number' => 'CT-UNIT-DELIV',
            'current_status' => Shipment::STATUS_DELIVERED,
            'expected_arrival' => $expected,
            'estimated_arrival' => $expected->copy()->subHours(5),
            'actual_arrival' => $expected->copy()->addHours(9),
        ]);

        $eval = $this->etaService->evaluate($shipment);

        $this->assertSame('Actual Arrival', $eval['comparison_label']);
        $this->assertTrue($eval['is_delayed']);
        $this->assertSame(9, $eval['delay_hours']);
        $this->assertSame('MEDIUM', $eval['delay_severity']);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function makeShipment(array $overrides = []): Shipment
    {
        return Shipment::query()->create(array_merge([
            'shipment_number' => 'CT-UNIT-001',
            'customer_id' => $this->customer->id,
            'created_by' => $this->operator->id,
            'carrier_id' => $this->carrier->id,
            'origin_location_id' => $this->origin->id,
            'destination_location_id' => $this->destination->id,
            'current_location_id' => $this->origin->id,
            'current_location_name' => $this->origin->name,
            'cargo_type' => 'Electronics',
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'expected_departure' => now()->subDays(3),
            'expected_arrival' => now()->addDays(3),
            'estimated_arrival' => now()->addDays(3),
        ], $overrides));
    }
}
