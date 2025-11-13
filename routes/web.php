<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\BarangController;

Route::get('/', [BarangController::class, 'index'])->name('barang.katalog');
Route::get('/bbb', function () {
    return view('tailwind' );
})->name('tailwind');

