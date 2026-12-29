<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\RecipeInteractionController;
use App\Http\Controllers\SavedRecipeController;
use App\Http\Controllers\Admin\QuizController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');

    Route::get('/recipes', [AdminController::class, 'recipes'])->name('recipes.index');
    Route::get('/recipes/create', [AdminController::class, 'createRecipe'])->name('recipes.create');
    Route::post('/recipes', [AdminController::class, 'storeRecipe'])->name('recipes.store');
    Route::patch('/recipes/{recipe}/publish', [AdminController::class, 'togglePublish'])->name('recipes.publish');
    Route::delete('/recipes/{recipe}', [AdminController::class, 'destroyRecipe'])->name('recipes.destroy');

    Route::get('/kuis', [AdminController::class, 'kuis'])->name('kuis');
    Route::get('/kuis', [QuizController::class, 'index'])->name('kuis');
});

Route::get('/', [RecipeController::class, 'index'])->name('recipes.index');

Route::get('/recipes', function () {
    return redirect()->route('recipes.catalog');
});

Route::get('/recipes/catalog', [RecipeController::class, 'catalog'])->name('recipes.catalog');

Route::middleware('auth')->group(function () {

    Route::get('/recipes/create', [RecipeController::class, 'create'])->name('recipes.create');
    Route::post('/recipes', [RecipeController::class, 'store'])->name('recipes.store');

    Route::get('/recipes/{recipe}/edit', [RecipeController::class, 'edit'])->name('recipes.edit');

    Route::match(['put', 'patch'], '/recipes/{recipe}', [RecipeController::class, 'update'])
        ->name('recipes.update');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password');

    Route::get('/postingan-saya', [ProfileController::class, 'myRecipes'])
        ->name('profile.posts');

    Route::get('/saved-recipes', [SavedRecipeController::class, 'index'])
        ->name('recipes.saved');

    Route::post('/recipes/{recipe}/save', [SavedRecipeController::class, 'toggle'])
        ->name('recipes.save');

    Route::post('/recipes/{recipe}/like', [RecipeInteractionController::class, 'toggleLike'])
        ->name('recipes.like');

    Route::post('/recipes/{recipe}/comments', [RecipeInteractionController::class, 'storeComment'])
        ->name('recipes.comments.store');

    Route::delete('/comments/{comment}', [RecipeInteractionController::class, 'destroyComment'])
        ->name('recipes.comments.destroy');

    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.readAll');
});

Route::get('/recipes/{recipe:slug}', [RecipeController::class, 'show'])
    ->name('recipes.show');

Route::view('/kuis', 'kuis')->name('kuis');
Route::post('/kuis/attempts', [QuizController::class, 'storeAttempt'])->name('kuis.attempts.store');