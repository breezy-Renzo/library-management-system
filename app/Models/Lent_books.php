<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lent_books extends Model
{
    //Attributes that are mass-assignable
    protected $fillable = [
        'user_name',
        'name_of_book',
        'return_date'
    ];
}
