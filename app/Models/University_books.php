<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class University_books extends Model
{
    //Attributes that are mass-assignable
    protected $fillable = [
        'name', 
        'author', 
        'summary', 
        'is_available'];
}
