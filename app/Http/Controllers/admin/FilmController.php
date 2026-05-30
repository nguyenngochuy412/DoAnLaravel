<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Film\CreateRequest;
use App\Http\Requests\admin\film\UpdateRequest;
use App\Models\admin\Cinema;
use App\Models\admin\Film;
use App\Models\admin\FilmCategory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use function PHPUnit\Framework\directoryExists;

class FilmController extends Controller
{
    public function index() {
        $films = Film::with('filmCategory')->paginate(10);

        // $film['timeNow'] = Carbon::now();

        // dd($film['timeNow']);

        return view('admin.pages.film.index')->with('films', $films);
    }

    //*********** Start Store Imgae */
    
    private function storeImage(Request $request): ?array {
        $fileBig = null;
        $file1 = null;
        $file2 = null;
        $file3 = null;
        if($request->hasFile('image_big')) {
            $origiName = $request->file('image_big')->getClientOriginalName();
            $fileBig = pathinfo($origiName, PATHINFO_FILENAME);

            $extension = $request->file('image_big')->getClientOriginalExtension();
            $fileBig = $fileBig . '_' . time() . '.' . $extension;

            $request->file('image_big')->move(public_path('images'), $fileBig);
        }

        if($request->hasFile('image_1')) {
            $origiName = $request->file('image_1')->getClientOriginalName();
            $file1 = pathinfo($origiName, PATHINFO_FILENAME);

            $extension = $request->file('image_1')->getClientOriginalExtension();
            $file1 = $file1 . '_' . time() . '.' . $extension;

            $request->file('image_1')->move(public_path('images'), $file1);
        }

        if($request->hasFile('image_2')) {
            $origiName = $request->file('image_2')->getClientOriginalName();
            $file2 = pathinfo($origiName, PATHINFO_FILENAME);

            $extension = $request->file('image_2')->getClientOriginalExtension();
            $file2 = $file2 . '_' . time() . '.' . $extension;

            $request->file('image_2')->move(public_path('images'), $file2);
        }

        if($request->hasFile('image_3')) {
            $origiName = $request->file('image_3')->getClientOriginalName();
            $file3 = pathinfo($origiName, PATHINFO_FILENAME);

            $extension = $request->file('image_3')->getClientOriginalExtension();
            $file3 = $file3 . '_' . time() . '.' . $extension;

            $request->file('image_3')->move(public_path('images'), $file3);
        }

        $array = [$fileBig, $file1, $file2, $file3];

        return $array;
    }

    //*********** End Store Image *************************/




    //******************** Upload Image  **********************/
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

    //******************** End Upload Image  **********************/


     //******************** Slug  **********************/

     public function slug(Request $request)
     {
         return response()->json([
             'slug' => Str::slug($request->name ?? ''),
         ]);
     }

    //******************** End Slug **********************/


    
    //********* Create Film **************************/

    public function create() {
        $filmCategories = FilmCategory::all();
        $cinemas = Cinema::all();
        return view('admin.pages.film.create')
        ->with('filmCategories', $filmCategories)
        ->with('cinemas', $cinemas);
    }

    public function store(CreateRequest $request) {

        $fileName = $this->storeImage($request);
        $imageBig = $fileName[0];
        $image1 = $fileName[1];
        $image2 = $fileName[2];
        $image3 = $fileName[3];
        $hour = '';
        $minute = '';
        $time = $request->time;
        if($time >= 60) {
            $hour = $time / 60;
            $minute = $time % 60;
            if($minute < 10) {
                $minute = '0'.$minute;
            }
        }else {
            $hour = 00;
            $minute = $time;
        }
        $newTime = floor($hour).':'.$minute;
        $film = new Film() ;
        $film->name = $request->name;
        $film->slug = $request->slug;
        $film->description = $request->description;
        $film->time = $newTime;
        $film->image_big = $imageBig;
        $film->image_1 = $image1;
        $film->image_2 = $image2;
        $film->image_3 = $image3;
        $film->demo = $request->demo;
        $film->film_category_id = $request->film_category_id;
        $film->cinema_film_id = $request->cinema_film_id;
        $film->save();

        return redirect()
        ->route('admin.film.index')
        ->with('msg', 'Them phim thanh cong');
    }

    //************** End Create Film *****************/


    //********* Update Film **************************/
    public function detail($id) {

        $filmCategories = FilmCategory::all();
        $cinemas = Cinema::all();

        $film = Film::findOrFail($id);

        return view('admin.pages.film.detail')
        ->with('film', $film)
        ->with('filmCategories', $filmCategories)
        ->with('cinemas', $cinemas);
    }

    public function update(UpdateRequest $request, string $id) {
        $film = Film::findOrFail($id);
        $oldBig = $film->image_big;
        $old1 = $film->image_1;
        $old2 = $film->image_2;
        $old3 = $film->image_3;

        $arrayData = $request->except('_token', '_method');

        $fileName = $this->storeImage($request);
        $imageBig = $fileName[0];
        $image1 = $fileName[1];
        $image2 = $fileName[2];
        $image3 = $fileName[3];
        
        if(!is_null($imageBig)) {
            $arrayData['image_big'] = $imageBig;

            if(!is_null($oldBig)) {
                unlink(public_path('images')."/".$oldBig);
            };
        };

        if(!is_null($image1)) {
            $arrayData['image_1'] = $image1;

            if(!is_null($old1)) {
                unlink(public_path('images')."/".$old1);
            };
        };

        if(!is_null($image2)) {
            $arrayData['image_2'] = $image2;

            if(!is_null($old2)) {
                unlink(public_path('images')."/".$old2);
            };
        };

        if(!is_null($image3)) {
            $arrayData['image_3'] = $image3;

            if(!is_null($old3)) {
                unlink(public_path('images')."/".$old3);
            };
        };

        $film->update($arrayData);

        return redirect()->route('admin.film.index')->with('msg', 'Cap nhat thanh cong');
    }


    //********* End Update Film **************************/

    //********* Delete Film **************************/
    public function destroy($id) {
        $film = Film::findOrFail($id)->delete();

        return redirect()->route('admin.film.index')->with('msg', 'Delete thanh cong');
    }

    //********* End Delete Film **************************/
}
