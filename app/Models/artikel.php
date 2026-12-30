<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class artikel extends Model
{
    protected $fillable = [
        'path_img',
        'judul',
        'deskripsi',
    ];
}
