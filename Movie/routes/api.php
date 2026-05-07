<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MovieController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\MovieListController;

// rutas públicas
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);


Route::middleware('auth:sanctum')->group(function () {

    Route::apiResource('movies', MovieController::class);

    
    Route::post('favorites', [FavoriteController::class, 'store']);
    Route::get('favorites', [FavoriteController::class, 'index']);
    Route::delete('favorites/{id}', [FavoriteController::class, 'destroy']);

    Route::apiResource('movie-lists', MovieListController::class);
    Route::post('movie-lists/{id}/movies', [MovieListController::class, 'addMovie']);
    Route::delete('movie-lists/{id}/movies/{movieId}', [MovieListController::class, 'removeMovie']);

    Route::post('reviews', [ReviewController::class, 'store']);
    Route::get('reviews', [ReviewController::class, 'index']);
    Route::get('reviews/my-reviews', [ReviewController::class, 'myReviews']);
    Route::delete('reviews/{id}', [ReviewController::class, 'destroy']);
});

