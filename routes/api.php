<?php

use App\Http\Controllers\Api\V1\LicenseApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('throttle:license-api')->group(function (): void {
    Route::get('/health', [LicenseApiController::class, 'health'])->withoutMiddleware('throttle:license-api');
    Route::post('/activate', [LicenseApiController::class, 'activate']);
    Route::post('/revalidate', [LicenseApiController::class, 'revalidate']);
    Route::post('/deactivate', [LicenseApiController::class, 'deactivate']);
});
