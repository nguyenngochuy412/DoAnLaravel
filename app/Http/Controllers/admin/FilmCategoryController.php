<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FilmCategory\CreateRequest;
use App\Http\Requests\admin\FilmCategory\UpdateRequest;
use App\Models\admin\FilmCategory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FilmCategoryController extends Controller
{
    //----------- Index ---------------//
    public function slug(Request $request)
    {
        return response()->json([
            'slug' => Str::slug($request->name ?? ''),
        ]);
    }

    public function index() {
        $filmCategories = FilmCategory::all();

        return view('admin.pages.film_category.index')->with('filmCategories', $filmCategories);
    }

    //-------------- End Index -------------//

    //-------------- Create ----------------//

    //******* Create Film Category */

    public function create() {
        return view('admin.pages.film_category.create');
    }

    public function store(CreateRequest $request) {
        // dd($request);

        $name = $request->name;
        $slug = $request->slug;
        $note = $request->note;

        $check = FilmCategory::create([
            'name' => $name,
            'slug' => $slug,
            'note' => $note,
        ]);

        $message = $check ? 'Create film category success' : 'Create film cateogry fail';

        return redirect()
        ->route('admin.film_category.index')
        ->with('msg', $message);
    }

    //-----------End Create --------------//

    /******* Update Film Category */
    public function detail($id) {
        $filmCategory = FilmCategory::findOrFail($id);

        return view('admin.pages.film_category.detail')->with('filmCategory', $filmCategory);
    }

    public function update(UpdateRequest $request, $id) {

        $newName = $request->name;
        $newSlug = $request->slug;
        $newNote = $request->note;

        $filmCategory = FilmCategory::find($id)
        ->update([
            'name' => $newName,
            'slug' => $newSlug,
            'note' => $newNote,
            'updated_at' => Carbon::now()
        ]);

        return redirect()->route('admin.film_category.index')->with('msg', 'Update success');
    }

    public function destroy($id) {
        $check = 'Delete fail';

        $filmCategorie = FilmCategory::find($id);

        if(count($filmCategorie->films) == 0) {
            $filmCategorie->delete();
            $check = 'Delete success';
        }

        $msg = $check ;

        return redirect()->route('admin.film_category.index')->with('msg', $msg);
    }
}
