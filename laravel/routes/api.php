<?php

use Illuminate\Support\Facades\Route;

Route::pattern('id','[0-9]+');
Route::apiResource('clients',\App\Http\Controllers\ClientController::class)->parameters(['clients'=>'id']);
Route::apiResource('cars',\App\Http\Controllers\CarController::class)->parameters(['cars'=>'id']);
Route::apiResource('services',\App\Http\Controllers\ServiceController::class)->parameters(['services'=>'id']);
Route::apiResource('repairs',\App\Http\Controllers\RepairController::class)->parameters(['repairs'=>'id']);
Route::apiResource('parts',\App\Http\Controllers\PartController::class)->parameters(['parts'=>'id']);
Route::apiResource('repair-parts',\App\Http\Controllers\RepairPartController::class)->parameters(['repair-parts'=>'id']);

Route::post('/auth/login',[\App\Http\Controllers\AuthController::class,'login']);
Route::get('/auth/me',[\App\Http\Controllers\AuthController::class,'me']);
Route::post('/auth/logout',[\App\Http\Controllers\AuthController::class,'logout']);
