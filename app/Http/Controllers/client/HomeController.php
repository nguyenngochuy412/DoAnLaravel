<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Models\admin\Cinema;
use App\Models\admin\City;
use App\Models\admin\Date;
use App\Models\admin\FilmCategory;
use App\Models\admin\TimeFilm;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {
        $filmCategories = FilmCategory::latest()->take(4)->get();
        $dates = Date::all();
        $cinemas = Cinema::all();
        return view('client.pages.home')->with('filmCategories', $filmCategories)
        ->with('dates' ,$dates)
        ->with('cinemas', $cinemas);
    }

    public function create(Request $request) {
        dd($request);
    }
}
