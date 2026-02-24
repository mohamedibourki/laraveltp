<?php

use App\Http\Controllers\StagiaireController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::resource('stagiaires', StagiaireController::class);

// clients and products CRUD
Route::resource('clients', \App\Http\Controllers\ClientController::class);
Route::resource('products', \App\Http\Controllers\ProductController::class);

// Route::resource('stagiaires', StagiaireController::class)->parameters([
//     'stagiaires'=>'stagiaires:slug'
// ]);