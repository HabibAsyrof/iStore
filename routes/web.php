<?php

use App\Http\Controllers\adminController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\IklanController;
use Illuminate\Support\Facades\Route;


Route::get('/', [FrontendController::class, 'index']);
Route::resource('admin', adminController::class);
Route::resource('frontend', FrontendController::class);
Route::resource('iklan', IklanController::class);
Route::get('/iklan/pantek', [IklanController::class, 'pantek']);