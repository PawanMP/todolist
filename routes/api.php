<?php

use App\Http\Controllers\Api\TodoApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('todos')->group(function () {
    Route::get('/', [TodoApiController::class, 'index']);
    Route::post('/', [TodoApiController::class, 'store']);
    Route::get('/{todo}', [TodoApiController::class, 'show']);
    Route::put('/{todo}', [TodoApiController::class, 'update']);
    Route::delete('/{todo}', [TodoApiController::class, 'destroy']);
    Route::patch('/{todo}/toggle', [TodoApiController::class, 'toggle']);
    Route::post('/bulk-update', [TodoApiController::class, 'bulkUpdate']);
});
