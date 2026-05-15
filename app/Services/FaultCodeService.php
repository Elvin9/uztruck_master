<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\FaultCode;
use App\Repositories\Contracts\FaultCodeRepositoryInterface;
use Illuminate\Support\Collection;

final class FaultCodeService
{
    public function __construct(
        private readonly FaultCodeRepositoryInterface $faultCodes,
    ) {}

    public function lookup(string $code): ?FaultCode
    {
        return $this->faultCodes->findByCode(trim($code));
    }

    /** @return Collection<int, FaultCode> */
    public function search(string $query, ?string $brand = null): Collection
    {
        $query = trim($query);

        if ($query === '') {
            return collect();
        }

        return $this->faultCodes->search($query, $brand);
    }
}
