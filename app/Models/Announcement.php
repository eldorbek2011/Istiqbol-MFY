<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'title_uz',
        'title_ru',
        'title_en',
        'body_uz',
        'body_ru',
        'body_en',
        'image',
    ];
}
