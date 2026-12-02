<?php

use App\Http\Controllers\CastellApiControllerV1;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->as('api.v1')->group(function () {
    Route::apiResource('castells', CastellApiControllerV1::class)->only(['index', 'show']);
    Route::apiResource('castells', CastellApiControllerV1::class)->except(['index', 'show'])->middleware('auth:sanctum');
});
