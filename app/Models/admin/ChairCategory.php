<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChairCategory extends Model
{
    use HasFactory;

    protected $table = 'chair_category';

    protected $guarded = [];

    public function chairs() {
        return $this->hasMany(Chair::class, 'chair_category_id');
    }

    public function timeFilm() {
        return $this->belongsTo(TimeFilm::class, 'time_id');
    }
}
