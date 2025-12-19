<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\FoodController;
use App\Http\Controllers\Api\OrderController;
// use App\Http\Controllers\Api\RecommendationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::middleware('api')->get('/test', function (Request $request) {
//     return response()->json(['message' => 'API is working!']);
// });

Route::get('/foods', [FoodController::class, 'index']);

Route::get('/foods', [FoodController::class, 'index']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/orders', [OrderController::class, 'myorders']);
    Route::get('/cart', [CartController::class, 'mycart']);
    // Route::get('/cart/remove/{id}', [CartController::class, 'destroy']); //delete pani use garna sakincha

    // // Recommendation routes
    // Route::get('/recommendations', [RecommendationController::class, 'getPersonalizedRecommendations']);
    // Route::get('/recommendations/trending', [RecommendationController::class, 'getTrendingFoods']);
    // Route::get('/recommendations/new-user', [RecommendationController::class, 'getNewUserRecommendations']);
    // Route::get('/recommendations/similar/{foodId}', [RecommendationController::class, 'getSimilarFoods']);
});
