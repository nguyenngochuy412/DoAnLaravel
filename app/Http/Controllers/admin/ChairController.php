<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\admin\Chair;
use App\Models\admin\ChairCategory;
use App\Models\admin\Room;
use Illuminate\Http\Request;

class ChairController extends Controller
{
    public function index () {
        $rooms = Room::all();
        return view('admin.pages.chair.index')
        ->with('rooms', $rooms);
    }

    // public function create() {
    //     $chairCategories = ChairCategory::all();
    //     return view('admin.pages.chair.create')
    //     ->with('chairCategories', $chairCategories);
    // }

    // public function store(Request $request) {

    //     $request->validate([
    //         'status' => 'required',
    //         'chair_category_id' => 'required',
    //     ],[
    //         'status.required' => 'Status phai nhap',
    //         'chair_category_id.required' => 'Chair category phai nhap',
    //     ]);

    //     $status = $request->status;
    //     $chair_category_id = $request->chair_category_id;

    //     $chairCategory = ChairCategory::find($chair_category_id);

    //     $check = '';

    //     if($chairCategory->col > count($chairCategory->chairs)) {
    //         for($i = 1; $i <= strlen($chairCategory->row); $i++) {
    //             for($j = count($chairCategory->chairs)+1; $j <= $chairCategory->col; $j++) {
    //                 $check = Chair::create([
    //                     'name' => $chairCategory->row.$j,
    //                     'price' => $chairCategory->price,
    //                     'status' => $status,
    //                     'time_id' => $chairCategory->time_id,
    //                     'chair_category_id' => $chair_category_id,
    //                 ]);
    //             }
    //         }
    //     } 

    //     $message = $check ? 'Create chair success' : 'Create chair fail';

    //     return redirect()
    //     ->route('admin.chair.index')
    //     ->with('msg', $message);
    // }

    public function destroy($id) {
        $chair = Chair::findOrFail($id);

        $chair_category_id = $chair->chair_category_id;

        $chairCategory = ChairCategory::find($chair_category_id);

        $chairDestroy = Chair::findOrFail($id)->delete();

        $chairCategory->update([
            'col' => $chairCategory->col - 1,
        ]);

        return redirect()->route('admin.chair.index')->with('msg', 'Delete thanh cong');
    }

    public function detail($id) {
        $chair = Chair::findOrFail($id);
        $chairCategories = ChairCategory::all();
        return view('admin.pages.chair.detail')
        ->with('chair', $chair)
        ->with('chairCategories', $chairCategories);
    }

    public function update(Request $request, $id) {

        $request->validate([
            'status' => 'required',
            'chair_category_id' => 'required',
        ],[
            'status.required' => 'Status phai nhap',
            'chair_category_id.required' => 'Chair category phai nhap',
        ]);
        
        $status = $request->status;

        $chair = Chair::findOrFail($id);

        $chair_category_id_old = $chair->chair_category_id;

        $chairAll = Chair::where('chair_category_id', $chair_category_id_old)->get();

        $chairCategoryOld = ChairCategory::find($chair_category_id_old);

        $chair_category_id_new = $request->chair_category_id;

        $chairCategoryNew = ChairCategory::find($chair_category_id_new);

        if($chair->chair_category_id != $request->chair_category_id) {
            $chairCategoryOld->update([
                'col' => $chairCategoryOld->col - 1,
            ]);
            $i = 0;
            foreach($chairAll as $chair) {
                $chair->update([
                    'name' => $chairCategoryOld->row.++$i,
                ]);
            }
            $chairCategoryNew->update([
                'col' => $chairCategoryNew->col + 1,
            ]);
            $chair->update([
                'name' => $chairCategoryNew->row.$chairCategoryNew->col,
                'price' => $chairCategoryNew->price,
                'status' => $status,
                'chair_category_id' => $chairCategoryNew->id,
                'time_id' => $chairCategoryNew->time_id,
            ]);
        } else {
            $chair->update([
                'status' => $status,
            ]);
        }

        return redirect()->route('admin.chair.index')->with('msg', 'Update thanh cong');
    }
}




