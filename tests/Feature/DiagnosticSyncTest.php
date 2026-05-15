<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\FaultCodeType;
use App\Enums\TruckBrand;
use App\Models\FaultCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class DiagnosticSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_sync_returns_all_fault_codes_for_offline_storage(): void
    {
        FaultCode::query()->create([
            'brand' => TruckBrand::Weichai,
            'code' => '1-4-1',
            'code_type' => FaultCodeType::Blink,
            'engine_model' => 'WP12',
            'title_uz' => 'CKP datchik',
            'fix_steps_uz' => ['1. Raz\'yomni tekshiring.'],
            'location_uz' => 'Flyukel yonida',
        ]);

        $response = $this->getJson('/api/diagnostics/sync');

        $response->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonStructure(['synced_at', 'count', 'results' => [['id', 'brand', 'code', 'fix_steps_uz']]]);
    }
}
