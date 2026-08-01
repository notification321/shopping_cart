<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class AdminLogin extends Controller
{
    public function showLogin(){
        return view("Auth.Adminlogin");
    }


     public function Login(Request $Request){
        dd($Request->all());
    }

    public function dashboard(){
        return view("Auth.adminDashboard");
    }

   public function Logout(){
    return redirect("login");
   }

}


