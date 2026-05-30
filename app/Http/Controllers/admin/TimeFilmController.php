<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\admin\Film;
use App\Models\admin\Room;
use App\Models\admin\TimeFilm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TimeFilmController extends Controller
{
    public function index() {
        $rooms = Room::all();
        return view('admin.pages.time_film.index')
        ->with('rooms', $rooms);
    }

    public function create() {
        $rooms = Room::all();
        $films = Film::all();
        return view('admin.pages.time_film.create')
        ->with('films', $films)
        ->with('rooms', $rooms);
    }

    public function store(Request $request) {
        $start = $request->start;
        $film_id = $request->film_id;
        $room_time_id = $request->room_time_id;

        $timeFilms = TimeFilm::where('room_time_id', $room_time_id)->get();
        $endLast = date('H:i:s', strtotime($timeFilms[count($timeFilms) - 1]['end']));
        
        $request->validate([
            'start' => 'required|before:$endLast',
            'film_id' => 'required',
            'room_time_id' => 'required',
        ],[
            'start.required' => 'Thoi gian bat dau phai nhap',
            'film_id.required' => 'Film phai nhap',
            'room_time_id.required' => 'Room phai nhap',
        ]);

        $hourStart = '';
        for($i = 0; $i < strlen($start); $i++) {
            if($start[$i] === ':'){
                break;
            }
            $hourStart .= $start[$i];
        };
        
        $minuteStart = '';
        for($i = 0; $i < strlen($start); $i++) {
            if($start[$i] === ':'){
                $minuteStart .= $start[$i+1].$start[$i+2];
            }
        };

        $film = Film::find($film_id);
        $timeFilm = $film->time;

        $hourFilm = '';
        for($i = 0; $i < strlen($timeFilm); $i++) {
            if($timeFilm[$i] === ':'){
                break;
            }
            $hourFilm .= $timeFilm[$i];
        };
        
        $minuteFilm = '';
        for($i = 0; $i < strlen($timeFilm); $i++) {
            if($timeFilm[$i] === ':'){
                $minuteFilm .= $timeFilm[$i+1].$timeFilm[$i+2];
                break;
            }
        };

        $hourEnd = $hourStart + $hourFilm;
        $minuteEnd = $minuteStart + $minuteFilm;

        // $end = ;
        $room = Room::find($room_time_id);

        $date = (date('Y-m-d', strtotime($room->date->date)));
        $dayEnd = date('d', strtotime($date));
        $monthEnd = date('m', strtotime($date));
        $yearEnd = date('Y', strtotime($date));
        $dateEnd = '';

        if($hourEnd >= 24) {
            $hourEnd = 1;
            $dayEnd += 1;
            if($dayEnd === 32 && ($monthEnd == 1 || $monthEnd == 3 || $monthEnd == 5 || $monthEnd == 7 || $monthEnd == 8 || $monthEnd == 10)) {
                $monthEnd += 1;
                $dayEnd = 1;
            }
            else if ($dayEnd === 31 && ($monthEnd == 4 || $monthEnd == 6 || $monthEnd == 9 || $monthEnd == 11) ){
                $monthEnd += 1;
                $dayEnd = 1;
            }
            else if($dayEnd === 30 && $monthEnd == 2) {
                $monthEnd += 1;
                $dayEnd = 1;
            } 
            else if ($dayEnd === 32 && $monthEnd == 12) {
                $dayEnd = 1;
                $monthEnd = 1;
                $yearEnd += 1;
            }
            $dateEnd = $yearEnd.'-'.$monthEnd.'-'.$dayEnd;
        } else {
            $dateEnd = $date;
        }

        if($minuteEnd == 60){
            $minuteEnd = 00;
        } else if ($minuteEnd > 60) {
            $minuteEnd -= 60;
        };
        
        $end = $hourEnd.':'.abs($minuteEnd).':00';

        $check = TimeFilm::create([
            'start' => $date.' '.$start.':00',
            'end' => $dateEnd.' '.$end,
            'room_time_id' => $room_time_id,
            'film_id' => $film_id,
        ]);

        $message = $check ? 'Create time film success' : 'Create time film fail';

        return redirect()
        ->route('admin.time_film.index')
        ->with('msg', $message);
    }

    public function detail($id) {
        $timeFilm = TimeFilm::findOrFail($id);
        $films = Film::all();
        $rooms = Room::all();
        $start = date('H:i', strtotime($timeFilm->start));
        return view('admin.pages.time_film.detail')
        ->with('start', $start)
        ->with('timeFilm', $timeFilm)
        ->with('films', $films)
        ->with('rooms', $rooms);
    }

    public function update($id, Request $request) {
        $request->validate([
            'start' => 'required|after:',
            'film_id' => 'required',
            'room_time_id' => 'required',
        ],[
            'start.required' => 'Thoi gian bat dau phai nhap',
            'film_id.required' => 'Film phai nhap',
            'room_time_id.required' => 'Room phai nhap',
        ]);

        $start = $request->start;
        $film_id = $request->film_id;
        $room_time_id = $request->room_time_id;

        $hourStart = '';
        for($i = 0; $i < strlen($start); $i++) {
            if($start[$i] === ':'){
                break;
            }
            $hourStart .= $start[$i];
        };
        
        $minuteStart = '';
        for($i = 0; $i < strlen($start); $i++) {
            if($start[$i] === ':'){
                $minuteStart .= $start[$i+1].$start[$i+2];
            }
        };

        $film = Film::find($film_id);
        $timeFilm = $film->time;

        $hourFilm = '';
        for($i = 0; $i < strlen($timeFilm); $i++) {
            if($timeFilm[$i] === ':'){
                break;
            }
            $hourFilm .= $timeFilm[$i];
        };
        
        $minuteFilm = '';
        for($i = 0; $i < strlen($timeFilm); $i++) {
            if($timeFilm[$i] === ':'){
                $minuteFilm .= $timeFilm[$i+1].$timeFilm[$i+2];
                break;
            }
        };

        $hourEnd = $hourStart + $hourFilm;
        $minuteEnd = $minuteStart + $minuteFilm;

        // $end = ;
        $room = Room::find($room_time_id);

        $date = (date('Y-m-d', strtotime($room->date->date)));
        $dayEnd = date('d', strtotime($date));
        $monthEnd = date('m', strtotime($date));
        $yearEnd = date('Y', strtotime($date));
        $dateEnd = '';

        if($hourEnd >= 24) {
            $hourEnd -= 24;
            $dayEnd += 1;
            if($dayEnd === 32 && ($monthEnd == 1 || $monthEnd == 3 || $monthEnd == 5 || $monthEnd == 7 || $monthEnd == 8 || $monthEnd == 10)) {
                $monthEnd += 1;
                $dayEnd = 1;
            }
            else if ($dayEnd === 31 && ($monthEnd == 4 || $monthEnd == 6 || $monthEnd == 9 || $monthEnd == 11) ){
                $monthEnd += 1;
                $dayEnd = 1;
            }
            else if($dayEnd === 30 && $monthEnd == 2) {
                $monthEnd += 1;
                $dayEnd = 1;
            } 
            else if ($dayEnd === 32 && $monthEnd == 12) {
                $dayEnd = 1;
                $monthEnd = 1;
                $yearEnd += 1;
            }
            $dateEnd = $yearEnd.'-'.$monthEnd.'-'.$dayEnd;
        } else {
            $dateEnd = $date;
        }

        if($minuteEnd == 60){
            $minuteEnd = 00;
        } else if ($minuteEnd > 60) {
            $minuteEnd -= 60;
        };

        if($hourEnd < 10) {
            $hourEnd = '0'.$hourEnd;
        }
        
        $end = $hourEnd.':'.abs($minuteEnd).':00';

        $check = TimeFilm::findOrFail($id)
        ->update([
            'start' => $date.' '.$start.':00',
            'end' => $dateEnd.' '.$end,
            'room_time_id' => $room_time_id,
            'film_id' => $film_id,
        ]);

        $message = $check ? 'Create time film success' : 'Create time film fail';

        return redirect()
        ->route('admin.time_film.index')
        ->with('msg', $message);
    }

    public function destroy($id) {
        
        $check = TimeFilm::findOrFail($id)->delete();

        $msg = $check ? 'Delete success' : 'Delete fail';

        return redirect()->route('admin.time_film.index')->with('msg', $msg);
    }
}
