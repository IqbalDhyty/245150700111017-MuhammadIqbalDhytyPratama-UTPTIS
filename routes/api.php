<?php

use App\Http\Controllers\inicontrollerdhyty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/products', [inicontrollerdhyty::class, 'index']);         
Route::get('/products/{id}', [inicontrollerdhyty::class, 'show']); 

Route::post('/products', [inicontrollerdhyty::class, 'store']);  

Route::put('/products/{id}', [inicontrollerdhyty::class, 'update']); 

Route::patch('/products/{id}', [inicontrollerdhyty::class, 'updateStock']); 

Route::delete('/products/{id}', [inicontrollerdhyty::class, 'destroy']); 