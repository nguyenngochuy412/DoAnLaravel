<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\FoodDrinks\CreateRequest;
use App\Http\Requests\admin\FoodDrinks\UpdateRequest;
use App\Models\admin\Cinema;
use App\Models\admin\Date;
use App\Models\admin\FoodDrinks;
use Illuminate\Http\Request;

class FoodFrinksController extends Controller
{
    public function index() {
        $food_drinks = FoodDrinks::all();
        return view('admin.pages.food_drinks.index')
        ->with('food_drinks', $food_drinks);
    }

    public function create() {
        $dates = Date::all();
        return view('admin.pages.food_dinks.create')
        ->with('dates', $dates);
    }

    private function storeImage(Request $request): ?string {
        $fileName = null;
        if($request->hasFile('image_url')) {
            $origiName = $request->file('image_url')->getClientOriginalName();
            $fileName = pathinfo($origiName, PATHINFO_FILENAME);

            $extension = $request->file('image_url')->getClientOriginalExtension();
            $fileName = $fileName . '_' . time() . '.' . $extension;

            $request->file('image_url')->move(public_path('images'), $fileName);
        }

        return $fileName;
    }

    public function uploadImage(Request $request) {
        if($request->hasFile('upload')) {
            $origiName = $request->file('upload')->getClientOriginalName();
            $fileName = pathinfo($origiName, PATHINFO_FILENAME);

            $extension = $request->file('upload')->getClientOriginalExtension();
            $fileName = $fileName . '_' . time() . '.' . $extension;

            $request->file('upload')->move(public_path('images'), $fileName);

            $url = asset('images/' . $fileName);

            return response()->json(['fileName' => $fileName, 'uploaded' => 1, 'url' => $url]);
        }
    }

    public function store(CreateRequest $request) {
        $fileName = $this->storeImage($request);
        $film = new FoodDrinks() ;
        $film->name = $request->name;
        $film->price = $request->price;
        $film->qty = $request->qty;
        $film->image_url = $fileName;
        $film->date_id = $request->date_id;
        $film->save();

        return redirect()->route('admin.food_drinks.index')->with('msg', 'Them do an, uong thanh cong');
    }

    public function detail($id) {
        $food_drink = FoodDrinks::findOrFail($id);
        $dates = Date::all();
        return view('admin.pages.food_drinks.detail')
        ->with('food_drink', $food_drink)
        ->with('dates', $dates);
    }

    public function update(UpdateRequest $request, $id) {
        $food_drink = FoodDrinks::findOrFail($id);
        $oldImage = $food_drink->image_url;

        $arrayData = $request->except('_token', '_method');

        $fileName = $this->storeImage($request);
        if(!is_null($fileName)) {
            $arrayData['image_url'] = $fileName;

            if(!is_null($oldImage)) {
                unlink(public_path('images')."/".$oldImage);
            }
        }

        $food_drink->update($arrayData);

        return redirect()->route('admin.food_drinks.index')->with('msg', 'Cap nhat thanh cong');
    }

    public function destroy($id) {
        $food_drink = FoodDrinks::findOrFail($id)->delete();

        return redirect()->route('admin.food_drinks.index')->with('msg', 'Delete thanh cong');
    }
}
