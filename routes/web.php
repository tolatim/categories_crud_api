<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/users', [UserController::class, 'index'])->name('users.index');

Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
Route::get('/users/{id}', [UserController::class, 'show']) ->  name('users.show')  -> where('id', '[0-9]+');
Route::get('/users/{name}/{email}', [UserController::class, 'search']) -> name('users.search');

// 
Route::get('/category', [CategoryController::class, 'index']) -> name('category.index');
Route::get('/category/create', [CategoryController::class, 'create']) -> name('category.create');
Route::post('/category/store', [CategoryController::class, 'store']) -> name('category.store');
Route::get('/category/edit/{id}', [CategoryController::class, 'edit']) -> name('category.edit');
Route::put('/category/update/{id}', [CategoryController::class, 'update']) -> name('category.update');
Route::delete('/category/delete/{id}', [CategoryController::class, 'delete']) -> name('category.delete');
// 
Route::get('/customer', [CustomerController::class, 'index']) -> name('customer.index');
Route::get('/movie', [MovieController::class, 'index']) -> name('movie.index');


// Product
Route::get('/products', [ProductController::class, 'index']) -> name('product.index');
Route::get('/products/create', [ProductController::class, 'create']) -> name('product.create');
Route::post('/products/store', [ProductController::class, 'store']) -> name('product.store');
Route::get('/products/edit/{id}', [ProductController::class, 'edit']) -> name('product.edit');
Route::put('/products/update/{id}', [ProductController::class, 'update']) -> name('product.update');
Route::delete('/products/delete/{id}', [ProductController::class, 'destroy']) -> name('product.delete');