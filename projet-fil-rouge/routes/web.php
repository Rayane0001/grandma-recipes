<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecetteController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/recettes', [RecetteController::class, 'index'])->name('recettes.index');
