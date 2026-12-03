<?php

use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

Route::redirect('/','/garage');
Route::view('/garage','garage.index')->name('garage');
Route::redirect('/services','/garage');
Route::get('/test',[TestController::class,'test'])->name('test');
