<?php

use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/services',[ServiceController::class,'index']);
Route::post('/services',[ServiceController::class,'store']);
Route::get('/services/{id}',[ServiceController::class,'show'])->whereNumber('id');
Route::match(['put','patch'],'/services/{id}',[ServiceController::class,'update'])->whereNumber('id');
Route::delete('/services/{id}',[ServiceController::class,'destroy'])->whereNumber('id');
