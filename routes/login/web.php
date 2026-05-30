

<?php

use App\Http\Controllers\GoogleController;
use App\Http\Controllers\users\UsersController;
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

//-----------------------------Login--------------------------------------//

Route::get('sign-in', function() {
    return view('login.pages.sign_in');
})->name('sign_in');

Route::get('sign-up', function() {
    return view('login.pages.sign_up');
})->name('sign_up');


//----------------------Google-----------------------------//
Route::get('redirect-google', [GoogleController::class, 'redirect'])
->name('google.redirect');
 
Route::get('call-back-google', [GoogleController::class, 'callback'])
->name('google.call.back');