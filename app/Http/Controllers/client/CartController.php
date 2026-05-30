<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Models\admin\Chair;
use App\Models\admin\Date;
use App\Models\admin\Film;
use App\Models\admin\TimeFilm;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function select_time($id) {
        $film = Film::find($id);
        $date = Date::all();
        foreach($date as $date) {
            
        }
        return view('client.pages.ticket')
        ->with('film', $film);
    }

    public function seat() {
        $time_film = TimeFilm::find(1);
        $chairCategories = $time_film->chairCategories;
        $single = [];
        $double = [];
        session()->put('cart', []);
        foreach($chairCategories as $chairCategories) {
            if($chairCategories->name === 'Ghe don') {
                $single[] = $chairCategories;
            }else if($chairCategories->name === 'Ghe doi') {
                $double[] = $chairCategories;
            }
        }
        return view('client.pages.seat')
        ->with('single', $single)
        ->with('double', $double);
    }

    public function add($id) {
        $cart = session()->get('cart', []);//tao session cart voi mang rong

        // if(array_key_exists($id, $cart)) {
        //     unset($cart[$id]);
        //     session()->put('cart', $cart);
        // }

        $chair = Chair::find($id);
        
        $cart[$id] = [
            'name' => $chair->name,
            'price' => $chair->price,
        ];

        session()->put('cart', $cart);//Day cac gia tri cua $cart len session cart(save)

        $price = 0;
        $name = [];
        foreach($cart as $item) {
            $price += $item['price'];
            $name[] = $item['name'].' ';
        }

        return response()->json([
            'message' => 'Them san pham vao gio hang thanh cong',
            'totalPrice' => $price,
            'totalName' => $name,
        ]);
    }

    public function check_out() {
        $cart = session()->get('cart', []);

        return view('client.pages.check-out')->with('cart', $cart);
    }
}
