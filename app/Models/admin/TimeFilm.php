<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TimeFilm extends Model
{
    use HasFactory;

    protected $table = 'time_film';

    protected $guarded = [];

    public function film() {
        return $this->belongsTo(Film::class, 'film_id');
    }

    public function room() {
        return $this->belongsTo(Room::class, 'room_time_id');
    }

    public function chairs() {
        return $this->hasMany(Chair::class, 'time_id');
    }

    public function chairCategories() {
        return $this->hasMany(ChairCategory::class, 'time_id');
    }
}
