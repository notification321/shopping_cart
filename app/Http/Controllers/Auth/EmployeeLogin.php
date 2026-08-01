<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class EmployeeLogin extends Controller
{
    public function empLogin(){
        return view("Auth.Employeelogin");
    }

    public function ELogin(Request $request){
        dd($request->all());
    }

    public function empDasboard(){
        return view("Auth.EmployeeDashboard");
    }

    public function Logout(){
        return redirect("emploginn");
    }
}
