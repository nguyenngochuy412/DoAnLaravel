<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FilmCategory extends Model
{
    use HasFactory;

    protected $table = 'film_category';

    protected $fillable =[
        'name', 
        'slug',
        'note',
    ];

    public function films() {
        return $this->hasMany(Film::class, 'film_category_id');
    }
}
