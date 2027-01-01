<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

// Public homepage
Route::get('/', function () {
    return view('home');
})->name('home');

// Public recipe listing
Route::get('/recipes', [RecipeController::class, 'index'])
    ->name('recipes.index');

// Protected recipe management routes
Route::middleware('auth')->group(function () {
    Route::resource('recipes', RecipeController::class)
        ->except(['index', 'show']);
});

// Public single recipe page
Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])
    ->name('recipes.show');

// Personal dashboard
Route::get('/dashboard', function () {

    $user = auth()->user();

    // Get the user's latest recipes
    $myRecipes = $user->recipes()
        ->with('category')
        ->latest()
        ->take(4)
        ->get();

    // Get the user's saved favourite recipes
    $favourites = $user->favourites()
        ->with('recipe.user', 'recipe.category')
        ->latest()
        ->take(4)
        ->get();

    // Dashboard statistics
    $recipeCount = $user->recipes()->count();
    $favouriteCount = $user->favourites()->count();

    return view('dashboard', compact(
        'myRecipes',
        'favourites',
        'recipeCount',
        'favouriteCount'
    ));

})->middleware(['auth', 'verified'])->name('dashboard');

// Protected profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Authentication routes
require __DIR__.'/auth.php';
