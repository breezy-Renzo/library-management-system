<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lent_book extends Model
{
    protected $primaryKey = 'lent_book_ID';

    //Attributes that are mass-assignable
    protected $fillable = [
        'user_name',
        'user_ID',
        'name_of_book',
        'return_date'
    ];

    protected $casts = [
        'return_date' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_ID', 'user_ID');
    }

}



