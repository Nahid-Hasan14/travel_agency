<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\backEnd\AdminController;
use App\Http\Controllers\backEnd\SliderController;
use App\Http\Controllers\BaseController;
use App\Http\Controllers\ContactController;

Route::get('/', [BaseController::class, 'index'])->name('index');
Route::get('/about-us', [BaseController::class, 'about'])->name('about');
Route::get('/contact-us', [BaseController::class, 'contact'])->name('contact');
Route::get('/login', [BaseController::class, 'login'])->name('login');
Route::get('/signup', [BaseController::class, 'signup'])->name('signup');
Route::get('/tour', [BaseController::class, 'tour'])->name('tour');
Route::get('/tour/tour-details', [BaseController::class, 'tourDetails'])->name('tour.details');
Route::get('/cart', [BaseController::class, 'cart'])->name('cart');
Route::get('/checkout', [BaseController::class, 'checkout'])->name('checkout');
Route::get('/shop-page', [BaseController::class, 'shop'])->name('shop');
Route::get('/product-details', [BaseController::class, 'product'])->name('product');
Route::get('/blog', [BaseController::class, 'blog'])->name('blog');
Route::get('/blog-details', [BaseController::class, 'blogDetails'])->name('blog.details');
// Route::post('/contact-submit', [ContactController::class, 'store'])->name('contact.submit');
Route::post('/contact/preview', [ContactController::class, 'preview'])->name('contact.preview');
Route::get('/contact/edit', [ContactController::class, 'edit'])->name('contact.edit');
Route::get('/contact/confirm', [ContactController::class, 'confirm'])->name('contact.confirm');


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//Admin Route
Route::prefix('admin')->group(function(){

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::prefix('slider')->name('slider.')->group(function(){

        Route::get('/manage', [SliderController::class, 'manage'])->name('manage');
        Route::get('/create', [SliderController::class, 'create'])->name('create');
        Route::post('/store', [SliderController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [SliderController::class, 'edit'])->name('edit');
        Route::post('/update/{id}', [SliderController::class, 'update'])->name('update');
        Route::get('/delete/{id}', [SliderController::class, 'delete'])->name('delete');
    });
});

