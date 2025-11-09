<?php

use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->group(function() {
Route::post("/create_task", [TaskController::class,"createTask"]);
Route::put("/update_task/{id}", [TaskController::class,"updateTask"]);
Route::delete("/delete_task/{id}",[TaskController::class, "deleteTask"]);

});

Route::post("/register", [UserController::class,"registerUser"]);

Route::post("/login", [UserController::class,"login"]);

