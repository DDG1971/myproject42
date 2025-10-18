<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facade extends Model
{
    protected $fillable = [
        'name',
        'material',
        'color_catalog',
        'color_number',
        'coating_type',
        'price',
    ];
}
