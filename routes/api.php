<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehicleController;


use App\Models\Company;
use App\Models\Employee;
use App\Models\Reward;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::apiResource('carts',CartController::class);
Route::apiResource('categories',CategoryController::class);
Route::apiResource('companies',CompanyController::class);
Route::apiResource('deliveries',DeliveryController::class);
Route::apiResource('orders',OrderController::class);
Route::apiResource('products',ProductController::class);
Route::apiResource('roles',RoleController::class);
Route::apiResource('service',ServiceController::class);
Route::apiResource('users',UserController::class);
Route::apiResource('vehicles',VehicleController::class);