<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cinema extends Model
{
    use HasFactory;

    protected $table = 'cinema';

    protected $guarded = [];

    public function dates() {
        return $this->hasMany(Date::class, 'cinema_id');
    }

    public function films() {
        return $this->hasMany(Film::class, 'cinema_film_id');
    }
}
