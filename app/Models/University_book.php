<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class University_book extends Model
{
    protected $primaryKey = 'book_ID'; 

    //Attributes that are mass-assignable
    protected $fillable = [
        'name', 
        'author', 
        'summary', 
    ];

    protected $casts = [
        'is_avaialble' => 'boolean'
    ];
}
