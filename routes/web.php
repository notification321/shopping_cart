<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminLogin;
use App\Http\Controllers\Auth\EmployeeLogin;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
//    Admin route
Route::get("login",[AdminLogin::class , "showLogin"]);
 Route::post("addlogin",[AdminLogin::class, "Login"]);
 Route::get("admindash",[AdminLogin::class , "dashboard"]);
Route::get("admin/logout", [AdminLogin::class,"Logout"]);
  
// employee route
Route::get("emploginn",[EmployeeLogin::class,"empLogin"]);
Route::post("Employee",[EmployeeLogin::class,"ELogin"]);
Route::get("empdashboard",[EmployeeLogin::class,"empDasboard"]);
Route::get("emp/logout", [EmployeeLogin::class,"Logout"]);