<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Route;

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


Route::get('/', [ProductController::class, 'welcome'])
 ->name('welcome');

/*Route::get('/', function () {
    return view('welcome');
});
*/

Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.show');
Route::get('/addToCart/{product}',[ProductController::class, 'addToCart'])->name('cart.add');

Route::get('/cart',[CartController::class, 'show'])->name('cart.show');
Route::get('/cart/add/{product}',[CartController::class, 'add'])->name('cart.add');
Route::get('/cart/remove/{product}',[CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/removeAll/{product}',[CartController::class, 'removeAll'])->name('cart.removeAll');
Route::get('/cart/{operation}/{product}',[CartController::class, 'operate'])->name('cart.operation');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
