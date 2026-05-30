<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Models\admin\Film;
use Illuminate\Http\Request;

class FilmController extends Controller
{   
    public function getBySlug($slug) {
        $film = Film::where('slug', $slug)->first();

        return view('client.pages.detail')->with('film', $film);
    }
}
