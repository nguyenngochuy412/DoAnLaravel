<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FoodDrinks extends Model
{
    use HasFactory;

    protected $table = 'food_drinks';

    protected $guarded = [];

    public function date() {
        return $this->belongsTo(Date::class, 'date_id');
    }
}
