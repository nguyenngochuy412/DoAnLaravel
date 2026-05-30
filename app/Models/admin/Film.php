<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Film extends Model
{
    use HasFactory;

    protected $table = 'film';

    protected $guarded = [];

    public function filmCategory() {
        return $this->belongsTo(FilmCategory::class, 'film_category_id');
    }

    public function timeFilm() {
        return $this->hasMany(TimeFilm::class, 'film_id');
    }

    public function cinema() {
        return $this->belongsTo(Cinema::class, 'cinema_film_id');
    }
}
