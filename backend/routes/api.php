<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (Prefix: /api)
|--------------------------------------------------------------------------
|
| Every route here is automatically prefixed with /api (configured in
| bootstrap/app.php) and always returns JSON responses.
|
*/

Route::get('/health', function () {
    try {
        DB::connection()->getPdo();
        $databaseName = DB::connection()->getDatabaseName();

        return response()->json([
            'status' => 'ok',
            'service' => 'Laravel REST API',
            'database' => $databaseName,
            'connection' => config('database.default'),
            'timestamp' => now()->toIso8601String(),
        ]);
    } catch (\Throwable $exception) {
        return response()->json([
            'status' => 'degraded',
            'service' => 'Laravel REST API',
            'database' => 'disconnected',
            'message' => 'Cannot connect to MySQL. Confirm Laragon MySQL is running on Port 3306.',
        ], 503);
    }
});

Route::get('/dashboard', [DashboardController::class, 'summary']);

Route::apiResource('categories', CategoryController::class);
Route::apiResource('transactions', TransactionController::class);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
