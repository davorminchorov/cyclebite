<?php

declare(strict_types=1);

use CycleBite\Catalog\CreateCategory\CreateCategoryController;
use CycleBite\Catalog\CreateRecipe\CreateRecipeController;
use CycleBite\Catalog\DeleteCategory\DeleteCategoryController;
use CycleBite\Catalog\DeleteRecipe\DeleteRecipeController;
use CycleBite\Catalog\GetCategoryList\GetCategoryListController;
use CycleBite\Catalog\GetRecipeDetail\GetRecipeDetailController;
use CycleBite\Catalog\ReorderCategories\ReorderCategoriesController;
use CycleBite\Catalog\SearchRecipes\SearchRecipesController;
use CycleBite\Catalog\SetNutritionalData\SetNutritionalDataController;
use CycleBite\Catalog\TagAllergens\TagAllergensController;
use CycleBite\Catalog\TagDietaryPatterns\TagDietaryPatternsController;
use CycleBite\Catalog\UpdateCategory\UpdateCategoryController;
use CycleBite\Catalog\UpdateRecipe\UpdateRecipeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Catalog Slice Routes
|--------------------------------------------------------------------------
|
| Routes for catalog management including categories, recipes, and modifiers.
|
*/

// All catalog routes require authentication and tenant context
Route::middleware(['auth:sanctum', 'tenant'])->prefix('api/v1')->group(function () {
    // Category routes
    Route::get('/categories', GetCategoryListController::class)
        ->name('categories.index');

    Route::post('/categories', CreateCategoryController::class)
        ->name('categories.store');

    Route::patch('/categories/{categoryId}', UpdateCategoryController::class)
        ->name('categories.update');

    Route::put('/categories/reorder', ReorderCategoriesController::class)
        ->name('categories.reorder');

    Route::delete('/categories/{categoryId}', DeleteCategoryController::class)
        ->name('categories.destroy');

    // Recipe routes
    Route::get('/recipes', SearchRecipesController::class)
        ->name('recipes.index');

    Route::get('/recipes/{recipeId}', GetRecipeDetailController::class)
        ->name('recipes.show');

    Route::post('/recipes', CreateRecipeController::class)
        ->name('recipes.store');

    Route::patch('/recipes/{recipeId}', UpdateRecipeController::class)
        ->name('recipes.update');

    Route::put('/recipes/{recipeId}/nutritional-data', SetNutritionalDataController::class)
        ->name('recipes.nutritional-data');

    Route::put('/recipes/{recipeId}/allergens', TagAllergensController::class)
        ->name('recipes.allergens');

    Route::put('/recipes/{recipeId}/dietary-patterns', TagDietaryPatternsController::class)
        ->name('recipes.dietary-patterns');

    Route::delete('/recipes/{recipeId}', DeleteRecipeController::class)
        ->name('recipes.destroy');
});
