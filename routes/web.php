<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\RecommendationController;
use App\Models\Order;
use Illuminate\Support\Facades\Route;


Route::get('/', [PagesController::class, 'home']);
Route::get('/viewfood/{id}', [PagesController::class, 'viewfood'])->name('viewfood');
Route::get('/categoryfood/{catid}', [FoodController::class, 'categoryfood'])->name('categoryfood');
Route::get('/search', [PagesController::class, 'search'])->name('search');
Route::post('/food/review', [ReviewController::class, 'review'])->middleware('auth')->name('food.review');
Route::get('/contact', function () {
    return view('contact');
})->name('contact');
Route::get('/about', function () {
    return view('about');
})->name('about');

//recommendation
Route::get('/recommendations', [RecommendationController::class, 'index'])
    ->name('recommendations.index'); // Optional: if only logged-in users can see recommendations



Route::middleware('auth')->group(function () {
    Route::post('/cart/store', [CartController::class, 'store'])->name('cart.store');
    Route::get('/mycart', [PagesController::class, 'mycart'])->name('mycart');
    Route::post('/cartdestroy', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::get('/checkout/{cartid}', [PagesController::class, 'checkout'])->name('checkout');

    //voucher
    Route::get('/vouchers', [VoucherController::class, 'index'])->name('vouchers.index');
    Route::post('/vouchers/apply', [VoucherController::class, 'apply'])->name('vouchers.apply');



    //order

    Route::post('/order/store/{cartid}/{code}', [OrderController::class, 'store'])->name('order.store');
    //esewa
    Route::get('/order/esewa/{cartid}', [OrderController::class, 'store_esewa'])->name('order.esewa');
    Route::get('/myorders', [PagesController::class, 'myorders'])->name('myorders');
    Route::post('/order/cancel', [PagesController::class, 'cancelorder'])->name('order.cancel');



    Route::post('/contact', function () {
        // Handle form submission (e.g., save to database or send email)
        return redirect()->route('contact')->with('success', 'Your message has been sent!');
    })->name('contact.submit');
});




Route::get('/dashboard', [DashboardController::class, 'dashboard'])->middleware(['auth', 'isadmin'])->name('dashboard');

Route::middleware(['auth', 'isadmin'])->group(function () {
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::post('/categories/{id}/update', [CategoryController::class, 'update'])->name('categories.update');
    Route::get('/categories/{id}/destroy', [CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/food', [FoodController::class, 'index'])->name('foods.index');
    Route::get('/food/create', [FoodController::class, 'create'])->name('foods.create');
    Route::post('/food/store', [FoodController::class, 'store'])->name('foods.store');
    Route::get('/food/{id}/edit', [FoodController::class, 'edit'])->name('foods.edit');
    Route::post('/food/{id}/update', [FoodController::class, 'update'])->name('foods.update');
    Route::get('food/{id}/destroy', [FoodController::class, 'destroy'])->name('foods.destroy');
    //Order
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/status/{orderid}/{status}', [OrderController::class, 'update_status'])->name('orders.status');

    //reviews
    Route::get('/reviews/show', [ReviewController::class, 'index'])->name('reviews.index');
    Route::get('/reviews/{id}/destroy', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // //recommendation analytics
    // Route::get('/recommendation-analytics', [RecommendationAnalyticsController::class, 'index'])->name('recommendation.analytics');
    // Route::get('/admin/recommendations/user/{userId}', [RecommendationAnalyticsController::class, 'getUserRecommendations'])->name('admin.user.recommendations');
    // Route::get('/admin/recommendations/food/{foodId}', [RecommendationAnalyticsController::class, 'getFoodInsights'])->name('admin.food.insights');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
