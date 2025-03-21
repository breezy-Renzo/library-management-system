<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    //Attributes that are mass-assignable
    protected $fillable = [
        'name',
        'password'
    ];

    //The attributes that should be hidden for serialization.
    protected $hidden = [
        'password',
        'remember_token'
    ];

    //Get the attributes that should be cast. 
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
