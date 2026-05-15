<?php

declare(strict_types=1);

use App\Http\Controllers\FaultCodeController;
use Illuminate\Support\Facades\Route;

Route::get('/diagnostics/sync', [FaultCodeController::class, 'sync'])
    ->name('diagnostics.sync');

Route::get('/diagnostics/search', [FaultCodeController::class, 'search'])
    ->name('diagnostics.search');

Route::get('/diagnostics/codes/{code}', [FaultCodeController::class, 'show'])
    ->where('code', '.*')
    ->name('diagnostics.show');
