<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\TruckBrand;
use App\Models\FaultCode;
use App\Services\DiagnosticService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class FaultCodeController extends Controller
{
    public function __construct(
        private readonly DiagnosticService $diagnostics,
    ) {}

    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'min:1', 'max:64'],
            'brand' => ['nullable', 'string', 'in:'.implode(',', TruckBrand::values())],
        ]);

        $results = $this->diagnostics->search(
            $validated['q'],
            $validated['brand'] ?? null,
        );

        return response()->json([
            'query' => $validated['q'],
            'count' => $results->count(),
            'results' => $results->map(fn (FaultCode $fault) => $this->serializeFault($fault)),
        ]);
    }

    public function sync(): JsonResponse
    {
        $faults = $this->diagnostics->allForOfflineSync();

        return response()->json([
            'synced_at' => now()->toIso8601String(),
            'count' => $faults->count(),
            'results' => $faults->map(fn (FaultCode $fault) => $this->serializeFault($fault)),
        ])->header('Cache-Control', 'no-cache, private');
    }

    public function show(string $code): JsonResponse
    {
        $fault = $this->diagnostics->lookup($code);

        if ($fault === null) {
            return response()->json([
                'message' => 'Xato kodi topilmadi.',
            ], 404);
        }

        return response()->json([
            'result' => $this->serializeFault($fault),
        ]);
    }

    /** @return array<string, mixed> */
    private function serializeFault(FaultCode $fault): array
    {
        return [
            'id' => $fault->id,
            'brand' => $fault->brand->value,
            'code' => $fault->code,
            'code_type' => $fault->code_type->value,
            'engine_model' => $fault->engine_model,
            'title_uz' => $fault->title_uz,
            'fix_steps_uz' => $fault->fix_steps_uz,
            'location_uz' => $fault->location_uz,
        ];
    }
}
