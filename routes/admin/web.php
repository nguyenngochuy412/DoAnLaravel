<?php

use App\Http\Controllers\admin\ChairCategoryController;
use App\Http\Controllers\admin\ChairController;
use App\Http\Controllers\admin\Date;
use App\Http\Controllers\admin\FilmCategoryController;
use App\Http\Controllers\admin\FilmController;
use App\Http\Controllers\admin\FoodFrinksController;
use App\Http\Controllers\admin\ProfileController;
use App\Http\Controllers\admin\SeatControler;
use App\Http\Controllers\admin\setup\IndexController;
use App\Http\Controllers\admin\setup\SetUpController;
use App\Http\Controllers\admin\TimeFilmController;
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

Route::prefix('admin')->middleware('check.login')->name('admin.')->group(function() {
    Route::get('home', function () {
        return view('admin.pages.home');
    })->name('home');
    
    Route::get('order', function() {
        return view('admin.pages.order');
    })->name('order');

    //----------------------- PROFILE --------------------------------//
    Route::get('profile/index', [ProfileController::class, 'index'])
    ->name('profile.index');

    //----------------------- END PROFILE --------------------------------//

    //----------------------- SET UP --------------------------------/
    Route::get('setup/index', [SetUpController::class, 'index'])
    ->name('setup.index');

    //----------------------- Cinema--------------------------------/

    Route::post('cinema/store', [SetUpController::class, 'store_cinema'])
    ->name('cinema.store');

    Route::get('cinema/detail/{id}', [SetUpController::class, 'detail_cinema'])
    ->name('cinema.detail');

    Route::post('cinema/update/{id}', [SetUpController::class, 'update_cinema'])
    ->name('cinema.update');

    Route::post('cinema/destroy/{id}', [SetUpController::class, 'destroy_cinema'])
    ->name('cinema.destroy');

    //----------------------- Date --------------------------------/
    Route::post('date/store', [SetUpController::class, 'store_date'])
    ->name('date.store');

    Route::get('date/detail/{id}', [SetUpController::class, 'detail_date'])
    ->name('date.detail');

    Route::post('date/update/{id}', [SetUpController::class, 'update_date'])
    ->name('date.update');

    Route::post('date/destroy/{id}', [SetUpController::class, 'destroy_date'])
    ->name('date.destroy');

    Route::post('city/destroy/{id}', [SetUpController::class, 'destroy_city'])
    ->name('city.destroy');

    //----------------------- Room --------------------------------/

    Route::post('room/store', [SetUpController::class, 'store_room'])
    ->name('room.store');

    Route::get('room/detail/{id}', [SetUpController::class, 'detail_room'])
    ->name('room.detail');

    Route::post('room/update/{id}', [SetUpController::class, 'update_room'])
    ->name('room.update');

    Route::post('room/destroy/{id}', [SetUpController::class, 'destroy_room'])
    ->name('room.destroy');

    //----------------------- END SET UP -----------------------------/

    //----------------------- TIME FILM -----------------------------/
    Route::get('time_film/index', [TimeFilmController::class, 'index'])
    ->name('time_film.index');

    Route::get('time_film/create', [TimeFilmController::class, 'create'])
    ->name('time_film.create');

    Route::post('time_film/store', [TimeFilmController::class, 'store'])
    ->name('time_film.store');

    Route::get('time_film/detail/{id}', [TimeFilmController::class, 'detail'])
    ->name('time_film.detail');

    Route::post('time_film/update/{id}', [TimeFilmController::class, 'update'])
    ->name('time_film.update');

    Route::post('time_film/destroy/{id}', [TimeFilmController::class, 'destroy'])
    ->name('time_film.destroy');

    //----------------------- END TIME FILM -----------------------------/


    //***********************FILM *****************************/
    Route::get('film/index',[FilmController::class, 'index'])
    ->name('film.index');

    Route::post('film/slug',[FilmController::class, 'slug'])
    ->name('film.slug');

    Route::get('film/create',[FilmController::class, 'create'])
    ->name('film.create');

    Route::post('film/store',[FilmController::class, 'store'])
    ->name('film.store');

    Route::get('film/detail/{id}', [FilmController::class, 'detail'])
    ->name('film.detail');

    Route::post('film/update/{id}', [FilmController::class, 'update'])
    ->name('film.update');

    Route::post('film/destroy/{id}', [FilmController::class, 'destroy'])
    ->name('film.destroy');

    Route::post('film-upload-image', [FilmController::class, 'uploadImage'])
    ->name('film.image.upload');

    /******************** END FILM ********************************/

    //*******************FILM CATEGORY */

    Route::get('film_category/index', [FilmCategoryController::class, 'index'])
    ->name('film_category.index');

    Route::post('film_category/slug',[FilmCategoryController::class, 'slug'])
    ->name('film_category.slug');

    Route::get('film_category/create', [FilmCategoryController::class, 'create'])
    ->name('film_category.create');

    Route::post('film_category/store', [FilmCategoryController::class, 'store'])
    ->name('film_category.store');

    Route::get('film_category/detail/{id}', [FilmCategoryController::class, 'detail'])
    ->name('film_category.detail');

    Route::post('film_category/update/{id}', [FilmCategoryController::class, 'update'])
    ->name('film_category.update');

    Route::post('film_category/destroy/{id}', [FilmCategoryController::class, 'destroy'])
    ->name('film_category.destroy');

    //******************END FILM CATEGORY *****************************/

    //--------------------- Chair Category -------------------------------------//
    Route::get('chair_category/index', [ChairCategoryController::class, 'index'])
    ->name('chair_category.index');

    Route::get('chair_category/create', [ChairCategoryController::class, 'create'])
    ->name('chair_category.create');

    Route::post('chair_category/store', [ChairCategoryController::class, 'store'])
    ->name('chair_category.store');

    Route::post('chair_category/destroy/{id}', [ChairCategoryController::class, 'destroy'])
    ->name('chair_category.destroy');

    Route::get('chair_category/detail/{id}', [ChairCategoryController::class, 'detail'])
    ->name('chair_category.detail');

    Route::post('chair_category/update/{id}', [ChairCategoryController::class, 'update'])
    ->name('chair_category.update');

    //--------------------- End Chair Category -------------------------------------//

    //--------------------- Chair -------------------------------------//
    Route::get('chair/index', [ChairController::class, 'index'])
    ->name('chair.index');

    Route::post('chair/destroy/{id}', [ChairController::class, 'destroy'])
    ->name('chair.destroy');

    Route::get('chair/detail/{id}', [ChairController::class, 'detail'])
    ->name('chair.detail');

    Route::post('chair/update/{id}', [ChairController::class, 'update'])
    ->name('chair.update');
    //--------------------- End Chair -------------------------------------//

    //--------------------- Food Dinks-------------------------------------//
    Route::get('food_drinks/index', [FoodFrinksController::class, 'index'])
    ->name('food_drinks.index');

    Route::get('food_drinks/create', [FoodFrinksController::class, 'create'])
    ->name('food_drinks.create');

    Route::post('food_drinks/store', [FoodFrinksController::class, 'store'])
    ->name('food_drinks.store');

    Route::get('food_drinks/detail/{id}', [FoodFrinksController::class, 'detail'])
    ->name('food_drinks.detail');

    Route::post('food_drinks/update/{id}', [FoodFrinksController::class, 'update'])
    ->name('food_drinks.update');

    Route::post('food_drinks/destroy/{id}', [FoodFrinksController::class, 'destroy'])
    ->name('food_drinks.destroy');
    //--------------------- End Food Dinks-------------------------------------//
});




Route::get('admin/review/index', function() {
    return view('admin.pages.review');
})->name('admin.review.index');



