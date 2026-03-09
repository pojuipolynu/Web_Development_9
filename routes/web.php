<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

//MAIN
Route::get('/', function () {
    return view('welcome');
});
//MAIN



//LOGIN
Route::get('/register', function () {
    return view('auth.register');
})->name('register.form');
Route::post('/register', [UserController::class, 'register'])->name('register');


Route::get('/login', function () {
    return view('auth.login');
})->name('login.form');
Route::post('/login', [UserController::class, 'login'])->name('login');


Route::post('/logout', [UserController::class, 'logout'])->name('logout');
//LOGIN


Route::middleware('auth')->group(function () {

    Route::get('/categories', [CategoryController::class, 'getAll'])->name('categories.full');
    Route::post('/categories', [CategoryController::class, 'create'])->name('categories.store');


    Route::get('/categories/create', function () {
        return view('categories.create');
    })->name('categories.create');


    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');



    Route::get('/products', [ProductController::class, 'getAll'])->name('products.full');
    Route::post('/products', [ProductController::class, 'create'])->name('products.store');


    Route::get('/products/create', [ProductController::class, 'createForm'])->name('products.create');


    Route::get('/categories/{category}/products', [ProductController::class, 'getByCategory'])->name('categories.products');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');

});