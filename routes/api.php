<?php

use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\MemberApiController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::apiResource('categories', CategoryApiController::class);
    Route::apiResource('members', MemberApiController::class);
});
