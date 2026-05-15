<?php

declare(strict_types=1);

namespace App\Providers;

use App\Repositories\Contracts\FaultCodeRepositoryInterface;
use App\Repositories\FaultCodeRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(FaultCodeRepositoryInterface::class, FaultCodeRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
