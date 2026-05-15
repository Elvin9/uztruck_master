<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\FaultCode;
use App\Repositories\Contracts\FaultCodeRepositoryInterface;
use Illuminate\Support\Collection;

final class FaultCodeRepository implements FaultCodeRepositoryInterface
{
    public function findByCode(string $code): ?FaultCode
    {
        return FaultCode::query()
            ->where('code', $code)
            ->first();
    }

    /** @return Collection<int, FaultCode> */
    public function search(string $query, ?string $brand = null): Collection
    {
        return $this->searchFuzzy($query, $brand);
    }

    /** @return Collection<int, FaultCode> */
    public function searchFuzzy(string $query, ?string $brand = null): Collection
    {
        $digits = $this->digitsOnly($query);
        $compact = $this->compactAlphanumeric($query);

        return FaultCode::query()
            ->when($brand !== null, fn ($q) => $q->where('brand', $brand))
            ->where(function ($q) use ($query, $digits, $compact): void {
                $q->where('code', 'like', "%{$query}%")
                    ->orWhere('title_uz', 'like', "%{$query}%");

                if ($digits !== '') {
                    $q->orWhereRaw(
                        "REGEXP_REPLACE(code, '[^0-9]', '') LIKE ?",
                        ["%{$digits}%"]
                    );
                }

                if ($compact !== '' && $compact !== $digits) {
                    $q->orWhereRaw(
                        "LOWER(REGEXP_REPLACE(code, '[^a-zA-Z0-9]', '')) LIKE ?",
                        ["%{$compact}%"]
                    );
                }
            })
            ->orderByRaw('CASE WHEN code = ? THEN 0 ELSE 1 END', [$query])
            ->orderBy('brand')
            ->orderBy('code')
            ->limit(50)
            ->get();
    }

    private function digitsOnly(string $value): string
    {
        return preg_replace('/\D/', '', $value) ?? '';
    }

    private function compactAlphanumeric(string $value): string
    {
        return strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $value) ?? '');
    }

    /** @return Collection<int, FaultCode> */
    public function all(): Collection
    {
        return FaultCode::query()
            ->orderBy('brand')
            ->orderBy('code')
            ->get();
    }
}
