<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventRegisterController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix("auth")->group(function () {
    Route::post("/register", [AuthController::class, "register"]);
    Route::post("/login", [AuthController::class, "login"]);
    Route::middleware("auth:sanctum")->group(function () {
        Route::get("/dashboard", [AuthController::class, "index"]);
        Route::get("/users", [AuthController::class, "users"]);
        Route::post("/logout", [AuthController::class, "logout"]);
    });
});

Route::middleware("auth:sanctum")->group(function () {
    Route::apiResource("/event-registers", EventRegisterController::class);
    Route::apiResource("/events", EventController::class);
    Route::get("/events/event-register/{event}", [EventController::class, "eventRegisters"]);
});
