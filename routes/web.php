<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('vendors', VendorController::class);
Route::resource('products', ProductController::class);
Route::resource('cart', CartController::class);

Route::resource('payments', PaymentController::class);
Route::resource('reviews', ReviewController::class);


Route::middleware(['auth'])->group(function(){

    Route::get('cart', [CartController::class,'index'])->name('cart.index');
    Route::post('cart/add/{product_id}', [CartController::class,'add'])->name('cart.add');
    Route::post('cart/update/{id}', [CartController::class,'update'])->name('cart.update');
    Route::delete('cart/remove/{id}', [CartController::class,'remove'])->name('cart.remove');

});


Route::middleware(['auth'])->group(function(){

    Route::get('orders', [OrderController::class,'index'])->name('orders.index');

    Route::post('orders/place', [OrderController::class,'placeOrder'])->name('orders.place');

});


Route::middleware(['auth'])->group(function(){

    Route::get('payments', [PaymentController::class,'index'])->name('payments.index');

    Route::post('payments', [PaymentController::class,'store'])->name('payments.store');

});


Route::middleware(['auth'])->group(function(){

Route::get('reviews',[ReviewController::class,'index'])->name('reviews.index');

Route::post('reviews',[ReviewController::class,'store'])->name('reviews.store');

});

require __DIR__.'/auth.php';
