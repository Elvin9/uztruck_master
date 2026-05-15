<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\FaultCodeType;
use App\Enums\TruckBrand;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'brand',
    'code',
    'code_type',
    'engine_model',
    'title_uz',
    'fix_steps_uz',
    'location_uz',
])]
class FaultCode extends Model
{
    protected $table = 'fault_codes';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'brand' => TruckBrand::class,
            'code_type' => FaultCodeType::class,
            'fix_steps_uz' => 'array',
        ];
    }
}
