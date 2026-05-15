<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\FaultCode;
use Illuminate\Support\Collection;

interface FaultCodeRepositoryInterface
{
    public function findByCode(string $code): ?FaultCode;

    /** @return Collection<int, FaultCode> */
    public function search(string $query, ?string $brand = null): Collection;

    /** @return Collection<int, FaultCode> */
    public function searchFuzzy(string $query, ?string $brand = null): Collection;

    /** @return Collection<int, FaultCode> */
    public function all(): Collection;
}
