<?php

namespace App\Http\Controllers\admin\setup;

use App\Http\Controllers\Controller;
use App\Models\admin\Cinema;
use App\Models\admin\City;
use App\Models\admin\Date;
use App\Models\admin\Room;
use Illuminate\Http\Request;

class SetUpController extends Controller
{
    public function index() {
        $cinemas = Cinema::all();
        $date_cinemas = $cinemas;
        $dates = Date::all();
        $room_dates = $dates;
        $rooms = Room::all();
        return view('admin.pages.setup.index')
        ->with('cinemas', $cinemas)
        ->with('date_cinemas', $date_cinemas)
        ->with('dates', $dates)
        ->with('room_dates', $room_dates)
        ->with('rooms', $rooms);
    }

    //----------------------------------------CINEMA----------------------------------------------------------//

    public function store_cinema(Request $request) {
        $name = $request->name_cinema;
        $address = $request->address;

        $request->validate([
            'name_cinema' => ['required'],
            'address' => ['required'],
        ],[
            'name_cinema.required' => 'Name buoc phai nhap' ,
            'address.required' => 'Address buoc phai nhap' ,
        ]);

        $check = Cinema::create([
            'name' => $name,
            'address' => $address,
        ]);

        $message = $check ? 'Create city success' : 'Create city fail';

        return redirect()
        ->route('admin.setup.index')
        ->with('msg_cinema', $message);
    }

    public function detail_cinema($id) {
        $cinema = Cinema::findOrFail($id);
        return view("admin.pages.setup.cinema.detail")
        ->with('cinema', $cinema);
    }

    public function update_cinema($id, Request $request) {
        $name = $request->name;
        $address = $request->address;

        $request->validate([
            'name' => ['required'],
            'address' => ['required'],
        ],[
            'name.required' => 'Name buoc phai nhap' ,
            'address.required' => 'Address buoc phai nhap' ,
        ]);

        $check = Cinema::findOrFail($id)->update([
            'name' => $name,
            'address' => $address,
        ]);

        $message = $check ? 'Update cinema success' : 'Update cinema fail';

        return redirect()
        ->route('admin.setup.index')
        ->with('msg_cinema', $message);
    }

    public function destroy_cinema($id) {
        $check = '';
        $cinema = Cinema::findOrFail($id);
        if(count($cinema->dates) == 0) {
            $check = $cinema->delete();
        }

        $message = $check ? 'Delete cinema success' : 'Delete cinema fail';

        return redirect()
        ->route('admin.setup.index')
        ->with('msg_cinema', $message);
    }


    //----------------------------------------END CINEMA----------------------------------------------------------//

    //----------------------------------------Date----------------------------------------------------------//

    public function store_date(Request $request) {
        // Validate
        $request->validate([
            'date' => ['required', 'after:today', 'unique:'.Date::class],
            'cinema_id' => ['required'],
        ],[
            'date.required' => 'Date buoc phai nhap ',
            'date.adter:today' => 'Date phai nhap sau hoac hom nay',
            'date.unique' => 'Date da duoc tao roi',
            'cinema_id.required' => 'cinema_id buoc phai nhap ',
        ]);

        $date = $request->date;
        $cinema_id = $request->cinema_id;

        $check = Date::create([
            'date' => $date,
            'cinema_id' => $cinema_id,
        ]);

        $message = $check ? 'Create date success' : 'Create date fail';

        return redirect()
        ->route('admin.setup.index')
        ->with('msg_date', $message);
    }

    public function detail_date($id) {
        $date = Date::findOrFail($id);
        $dateNew = (date('Y-m-d', strtotime($date->date)));
        $cinemas = Cinema::all();
        return view('admin.pages.setup.date.detail')
        ->with('date', $date)
        ->with('dateNew', $dateNew)
        ->with('cinemas', $cinemas);
    }

    public function update_date(Request $request, $id) {
        $request->validate([
            'date' => ['required', 'after:today', 'unique:'.Date::class],
            'cinema_id' => ['required'],
        ],[
            'date.required' => 'Date buoc phai nhap ',
            'date.adter:today' => 'Date phai nhap sau hoac hom nay',
            'date.unique' => 'Date da duoc tao roi',
            'cinema_id.required' => 'cinema_id buoc phai nhap ',
        ]);

        $check = Date::findOrFail($id)->update([
            'date' => $request->date,
            'cinema_id' => $request->cinema_id,
        ]);

        $message = $check ? 'Update date success' : 'Update date fail';

        return redirect()
        ->route('admin.setup.index')
        ->with('msg_date', $message);
    }

    public function destroy_date($id) {
        $check = '';
        $date = Date::findOrFail($id);
        if(count($date->rooms) == 0 && count($date->foodDrinks) == 0) {
            $check = $date->delete();
        }

        $message = $check ? 'Delete date success' : 'Delete date fail';

        return redirect()
        ->route('admin.setup.index')
        ->with('msg_date', $message);
    }

    //----------------------------------------END Date----------------------------------------------------------//


    public function store_room(Request $request) {
        $name = $request->name_room;
        $status = $request->status;
        $date_id = $request->date_id;

        $request->validate([
            'name_room' => ['required'],
            'status' => ['required'],
            'date_id' => ['required'],
        ],[
            'name_room.required' => 'Name buoc phai nhap' ,
            'status.required' => 'Status buoc phai nhap' ,
            'date_id.required' => 'Cinema buoc phai nhap ',
        ]);

        $check = Room::create([
            'name' => $name,
            'status' => $status,
            'date_id' => $date_id,
        ]);

        $message = $check ? 'Create room success' : 'Create room fail';

        return redirect()
        ->route('admin.setup.index')
        ->with('msg_room', $message);
    }

    public function detail_room($id) {
        $room = Room::findOrFail($id);
        $dates = Date::all();
        return view('admin.pages.setup.room.detail')
        ->with('room', $room)
        ->with('dates', $dates);
    }

    public function update_room($id, Request $request) {

        $request->validate([
            'name' => ['required'],
            'status' => ['required'],
            'date_id' => ['required'],
        ],[
            'name.required' => 'Name buoc phai nhap' ,
            'status.required' => 'Status buoc phai nhap' ,
            'date_id.required' => 'date_id buoc phai nhap ',
        ]);

        $name = $request->name;
        $status = $request->status;
        $date_id = $request->date_id;

        $check = Room::findOrFail($id)->update([
            'name' => $name,
            'status' => $status,
            'date_id' => $date_id,
        ]);

        $message = $check ? 'Update room success' : 'Update room fail';

        return redirect()
        ->route('admin.setup.index')
        ->with('msg_room', $message);
    }

    public function destroy_room($id) {
        $check = '';
        $room = Room::findOrFail($id);
        if(count($room->timeFilms) == 0) {
            $check = $room->delete();
        }

        $message = $check ? 'Delete room success' : 'Delete room fail';

        return redirect()
        ->route('admin.setup.index')
        ->with('msg_room', $message);
    }
}
