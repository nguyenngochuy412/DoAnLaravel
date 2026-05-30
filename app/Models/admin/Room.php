<?php

namespace App\Models\admin;

use App\Models\admin\chair\DoubleChair;
use App\Models\admin\chair\SingleChair;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $table = 'room';

    protected $guarded = [];

    public function timeFilms() {
        return $this->hasMany(TimeFilm::class, 'room_time_id');
    }

    public function date() {
        return $this->belongsTo(Date::class, 'date_id');
    }
}
