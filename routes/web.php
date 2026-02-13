<?php
Route::get('/test', function () {
    return 'Laravel работает';
});

use App\Http\Controllers\ApplicationController;

Route::get('/applications', [ApplicationController::class, 'index']);
Route::get('/applications/create', [ApplicationController::class, 'create']);
Route::post('/applications', [ApplicationController::class, 'store']);

Route::get('/applications/{id}/edit', [ApplicationController::class, 'edit']);
Route::put('/applications/{id}', [ApplicationController::class, 'update']);

Route::post('/applications/{id}/submit', [ApplicationController::class, 'submit']);
