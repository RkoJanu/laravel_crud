<?php
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StaffController::class, 'index']);
Route::get("/create", [StaffController::class, 'create']);
Route::post("/store", [StaffController::class, 'store']);
Route::get("/{id}/edit", [StaffController::class, 'edit']);
Route::put("/{id}/update", [StaffController::class, 'update']);
Route::get("/delete/{id}", [StaffController::class, 'destroy']);
