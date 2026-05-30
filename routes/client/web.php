<?php

use App\Http\Controllers\client\CartController;
use App\Http\Controllers\client\FilmController as ClientFilmController;
use App\Http\Controllers\client\HomeController;
use App\Http\Controllers\client\UsersController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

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


Route::prefix('client')->middleware('auth')->name('client.')->group(function() {
    Route::get('home', [HomeController::class, 'index'])
    ->name('home');

    Route::get('create', [HomeController::class, 'create'])
    ->name('create');

    Route::get('shop-detail/{slug}', [ClientFilmController::class, 'getBySlug'])
    ->name('film.get.by.slug');
    
    Route::get('seat', [CartController:: class, 'seat'])->name('seat');

    Route::get('cart/add-item/{id}', [CartController::class, 'add'])
    ->name('cart.add.item');

    Route::get('check-out', [CartController::class, 'check_out'])
    ->name('price.check-out');
    
    Route::get('ticket/{id}', [CartController::class, 'select_time'])
    ->name('ticket');
});

Route::get('cart', function() {
    dd(session()->get('cart', []));
});