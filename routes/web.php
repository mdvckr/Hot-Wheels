<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/shop/{slug}', [ShopController::class, 'show'])->name('product.detail');
Route::get('/categories', [ShopController::class, 'categories'])->name('categories');
Route::get('/new-arrival', [ShopController::class, 'newArrival'])->name('new-arrival');
Route::get('/about', function () {
    return view('about');
})->name('about');