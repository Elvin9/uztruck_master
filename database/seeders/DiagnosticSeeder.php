<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\FaultCode;
use Database\Seeders\Catalog\RealWorldFaultCatalog;
use Illuminate\Database\Seeder;

final class DiagnosticSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = RealWorldFaultCatalog::all();

        // Replace entire catalog (removes legacy 50-sample rows and duplicates).
        FaultCode::query()->delete();

        foreach ($catalog as $row) {
            FaultCode::query()->create([
                'brand' => $row['brand'],
                'code' => $row['code'],
                'code_type' => $row['code_type'],
                'engine_model' => $row['engine_model'],
                'title_uz' => $row['title_uz'],
                'fix_steps_uz' => $row['fix_steps_uz'],
                'location_uz' => $row['location_uz'],
            ]);
        }

        $this->command?->info('DiagnosticSeeder: '.count($catalog).' fault codes loaded (legacy samples removed).');
    }
}
