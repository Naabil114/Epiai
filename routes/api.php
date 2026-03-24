<?php

use App\Http\Controllers\Api\V1\BarangController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('admin/barang',[BarangController::class,'index']);
Route::post('admin/barang/store',[BarangController::class,'store']);