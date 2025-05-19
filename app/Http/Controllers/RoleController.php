<?php

namespace App\Http\Controllers;
use App\Models\User;

use App\Enums\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    public function index(){
        $user = UserRole::Admin;
        if(Auth::user()->role == $user){
            return view('admin.home');
        }
        else{
            return view('dashboard');
        }
    }
}
