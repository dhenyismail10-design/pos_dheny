<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\CustomersController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/category', [CategoriesController::class, 'index'])->name('category.index');
Route::get('/category/create', [CategoriesController::class, 'create'])->name('category.create');
Route::post('/category', [CategoriesController::class, 'store'])->name('category.store');
Route::get('/category/{id}/edit', [CategoriesController::class, 'edit'])->name('category.edit');
Route::put('/category/{id}', [CategoriesController::class, 'update'])->name('category.update');
Route::delete('/category/{id}', [CategoriesController::class, 'destroy'])->name('category.destroy');


//customers routes
Route::get('/customerr', [CustomersController::class, 'index'])->name('customerrs.index');
Route::get('/customerr/create', [CustomersController::class, 'create'])->name('customerrs.create');
Route::post('/customerr', [CustomersController::class, 'store'])->name('customerrs.store');
Route::get('/customerr/{id}/edit', [CustomersController::class, 'edit'])->name('customerrs.edit');
Route::put('/customerr/{id}', [CustomersController::class, 'update'])->name('customerrs.update');
Route::delete('/customerr/{id}', [CustomersController::class, 'destroy'])->name('customerrs.destroy');


