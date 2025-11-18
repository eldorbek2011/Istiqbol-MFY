<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MahallaChairman extends Model
{
    protected $fillable = [
        'name_uz',
        'name_ru',
        'name_en',
        'description_uz',
        'description_ru',
        'description_en',
        'phone',
        'reception_days',
        'image',
    ];
}
