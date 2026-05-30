<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Date extends Model
{
    use HasFactory;

    protected $table = 'date';

    protected $guarded = [];

    public function cinema() {
        return $this->belongsTo(Cinema::class, 'cinema_id');
    }

    public function rooms() {
        return $this->hasMany(Room::class, 'date_id');
    }

    public function foodDrinks() {
        return $this->hasMany(FoodDrinks::class, 'date_id');
    }
}
