<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;

Route::get('/buku',[BukuController::class,'index'])->name('buku.index');

