<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\FaultCode;
use App\Repositories\Contracts\FaultCodeRepositoryInterface;
use Illuminate\Support\Collection;

final class DiagnosticService
{
    public function __construct(
        private readonly FaultCodeRepositoryInterface $faultCodes,
    ) {}

    /**
     * Fuzzy qidiruv: "141" → "1-4-1", "p101" → "P0101", "6399" → "639-9".
     *
     * @return Collection<int, FaultCode>
     */
    public function search(string $query, ?string $brand = null): Collection
    {
        $query = trim($query);

        if ($query === '') {
            return collect();
        }

        $exact = $this->faultCodes->findByCode($query);
        $results = $this->faultCodes->searchFuzzy($query, $brand);

        if ($exact !== null && ! $results->contains(fn (FaultCode $row): bool => $row->id === $exact->id)) {
            $results->prepend($exact);
        }

        return $results->unique('id')->values();
    }

    public function lookup(string $code): ?FaultCode
    {
        $code = trim($code);

        if ($code === '') {
            return null;
        }

        return $this->faultCodes->findByCode($code)
            ?? $this->search($code)->first();
    }

    /** @return Collection<int, FaultCode> */
    public function allForOfflineSync(): Collection
    {
        return $this->faultCodes->all();
    }
}
