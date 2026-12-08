<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name("index");


Route::get('/chisiamo', function () {
    return view('chisiamo');
})->name("chisiamo");


Route::get('/partner', function () {
    return view('compagnie');
})->name("partner");


Route::get('/contatti', function () {
    return view('contatti');
})->name("contatti");