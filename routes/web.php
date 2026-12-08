<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'index'])->name("index");

Route::get('/today', [PageController::class, 'today'])->name("futuri");


Route::get('/chisiamo',[PageController::class, 'about'])->name("chisiamo");


Route::get('/partner', [PageController::class, 'partner'])->name("partner");


Route::get('/contatti',[PageController::class, 'contacts'])->name("contatti");