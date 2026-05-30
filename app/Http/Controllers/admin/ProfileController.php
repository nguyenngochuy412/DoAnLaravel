<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(Request $request) {
        
        return view('admin.pages.profile' ,[
            'user' => $request->user(),
        ])
        ;
    }
}
