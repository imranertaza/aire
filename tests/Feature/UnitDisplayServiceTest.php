<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Services\UnitDisplayService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class UnitDisplayServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_bangladesh_default_display_standards(): void
    {
        Cache::forget('settings');
        $service = app(UnitDisplayService::class);
        $standards = $service->getStandards();

        $this->assertCount(17, $standards);
        $this->assertSame('sq ft', $service->getDisplayUnit('area'));
        $this->assertSame('inch', $service->getDisplayUnit('length'));
        $this->assertSame('CFM', $service->getDisplayUnit('airflow'));
        $this->assertSame('BDT', $service->getDisplayUnit('currency'));
        $this->assertSame('৳', currency_symbol());
        $this->assertSame('৳924.19', format_price(924.19));
    }

    public function test_updates_display_units_and_formats_price_directly_without_fx(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('update-settings', 'user'));

        $payload = [
            'display_units' => json_encode([
                'area'     => 'm²',
                'airflow'  => 'm³/h',
                'currency' => 'USD',
            ]),
        ];

        $this->actingAs($user, 'user')
            ->postJson('/api/settings/update', $payload)
            ->assertStatus(200);

        Cache::forget('settings');

        $this->assertSame('m²', display_unit('area'));
        $this->assertSame('m³/h', display_unit('airflow'));
        $this->assertSame('$', currency_symbol());
        $this->assertSame('$924.19', format_price(924.19));
    }

    public function test_converts_airflow_area_power_and_temperature_to_default_display(): void
    {
        Cache::forget('settings');

        // Default BD standards: airflow = CFM, area = sq ft, power = W, temperature = °C
        $this->assertSame('153 CFM', format_unit('airflow', '260 m³/h', 'm³/h'));
        $this->assertSame('215–538 sq ft', format_unit('area', '20–50 m²', 'm²'));
        $this->assertSame('30–120 W', format_unit('power', '30–120 W', 'W'));

        $user = User::factory()->create();

        // Switch temperature to °F and airflow to L/s
        Setting::updateOrCreate(['label' => 'display_units'], [
            'title'     => 'Display Units',
            'value'     => json_encode(['temperature' => '°F', 'airflow' => 'L/s']),
            'createdBy' => $user->id,
            'updatedBy' => $user->id,
        ]);
        Cache::forget('settings');

        $this->assertSame('68 °F', format_unit('temperature', '20 °C', '°C'));
        $this->assertSame('72.22 L/s', format_unit('airflow', '260 m³/h', 'm³/h'));
    }
}
