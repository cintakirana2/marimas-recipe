<?php

use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RecipeController::class, 'index'])->name('recipes.index');
Route::get('/recipes/catalog', [RecipeController::class, 'catalog'])->name('recipes.catalog');
Route::get('/recipes/{recipe:slug}', [RecipeController::class, 'show'])->name('recipes.show');

Route::view('/kuis','kuis')->name('kuis');


Route::view('/kuis', 'kuis')->name('kuis');

