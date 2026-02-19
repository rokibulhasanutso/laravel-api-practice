<?php

use App\Http\Controllers\Api\V1\Postcontroller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/test', function () {
    return ["message" => "API Test working."];
});

Route::prefix('v1')->group(function () {
    Route::apiResource("posts", Postcontroller::class);
});