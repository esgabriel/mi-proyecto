<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class EmailBlackList extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'event',
        'error',
        'line',
        'data',
    ];

   

}
