<?php

namespace App\Http\Controllers;
use App\Models\User;

use App\Enums\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    public function index(){

        if(Auth::user()->role == UserRole::Admin->value){
            return view('admin.home');
        }
        else{
            return view('dashboard');
        }
    }
}
