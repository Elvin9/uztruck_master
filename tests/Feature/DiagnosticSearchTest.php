<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\FaultCodeType;
use App\Enums\TruckBrand;
use App\Models\FaultCode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class DiagnosticSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_fuzzy_search_matches_blink_code_without_dashes(): void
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

        $response = $this->getJson('/api/diagnostics/search?q=141');

        $response->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('results.0.code', '1-4-1');
    }

    public function test_search_requires_query(): void
    {
        $this->getJson('/api/diagnostics/search')
            ->assertUnprocessable();
    }
}
