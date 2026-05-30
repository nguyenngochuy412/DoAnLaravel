<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chair extends Model
{
    use HasFactory;

    protected $table = 'chair';

    protected $guarded = [];

    public function timeFilm() {
        return $this->belongsTo(TimeFilm::class, 'time_id');
    }

    public function chairCategory() {
        return $this->belongsTo(ChairCategory::class, 'chair_category_id');
    }
}
