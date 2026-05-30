<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChairCategory\CreateRequest;
use App\Http\Requests\ChairCategory\UpdateRequest;
use App\Models\admin\Chair;
use App\Models\admin\ChairCategory;
use App\Models\admin\Room;
use App\Models\admin\TimeFilm;
use Illuminate\Http\Request;

class ChairCategoryController extends Controller
{
    public function index() {
        $rooms = Room::all();
        return view('admin.pages.chair_category.index')
        ->with('rooms', $rooms);
    }

    public function create() {
        $timeFilms = TimeFilm::all();
        return view('admin.pages.chair_category.create')
        ->with('timeFilms', $timeFilms);
    }

    public function store(CreateRequest $request) {
        
        $name = $request->name;
        $row = $request->row;
        $col = $request->col;
        $price = $request->price;
        $time_id = $request->time_id;

        $check = $chairCategory = ChairCategory::create([
            'name' => $name,
            'row' => $row,
            'col' => $col,
            'price' => $price,
            'time_id' => $time_id,
        ]);

        for($i = 1; $i <= strlen($row); $i++) {
            for($j = 1; $j <= $col; $j++) {
                Chair::create([
                    'name' => $row.$j,
                    'price' => $price,
                    'time_id' => $time_id,
                    'chair_category_id' => $chairCategory->id,
                ]);
            }
        }

        $message = $check ? 'Create chair category success' : 'Create chair category fail';

        return redirect()
        ->route('admin.chair_category.index')
        ->with('msg', $message);
    }

    public function destroy($id) {
        $chairCategory = ChairCategory::findOrFail($id);
        if(count($chairCategory->chairs) === 0) {
            $chairCategory->delete();
            $msg = 'Delete thanh cong';
        }else {
            $msg = 'Hay xoa cac ghe rui moi dc xoa';
        }

        return redirect()->route('admin.chair_category.index')->with('msg', $msg);
    }

    public function detail($id) {
        $chairCategory = ChairCategory::findOrFail($id);
        $timeFilms = TimeFilm::all();
        return view('admin.pages.chair_category.detail')
        ->with('chairCategory', $chairCategory)
        ->with('timeFilms', $timeFilms);
    }

    public function update(UpdateRequest $request, $id) {
        $arrayData = $request->except('_token');

        $chairCategory = ChairCategory::findOrFail($id);

        $chair = Chair::where('chair_category_id', $id)->get();
        $chairId = 0;
        foreach($chair as $chair) {
            if($chair->id > $chairId) {
                $chairId = $chair->id;
            }
        }

        $rowNew = $request->row;
        $colNew = $request->col;
        $time_id = $request->time_id;
        $price = $request->price;

        if($chairCategory->row != $rowNew) {
            $chairAll = Chair::where('chair_category_id', $id)->get();
            $i = 1;
            foreach($chairAll as $chair) {
                $chair->update([
                    'name' => $rowNew.$i++,
                ]);
            }
        }

        if($chairCategory->col < $colNew) {
            for($i = 1; $i <= strlen($rowNew); $i++) {
                for($j = $chairCategory->col + 1; $j <= $colNew; $j++) {
                    Chair::create([
                        'name' => $rowNew.$j,
                        'price' => $price,
                        'time_id' => $time_id,
                        'chair_category_id' => $id,
                    ]);
                }
            }
        } else if($chairCategory->col > $colNew) {
            for($i = 1; $i <= strlen($rowNew); $i++) {
                for($j = $chairCategory->col - 1; $j >= $colNew; $j--) {
                    $chairDestroy = Chair::findOrFail($chairId)->delete();
                }
            }
        }

        $chairCategory->update($arrayData);

        return redirect()->route('admin.chair_category.index')->with('msg', 'Update thanh cong');
    }
} 

