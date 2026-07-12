<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class adminController extends Controller
{
    function index(){
        return view('Admin.layout.admin');
    }
    function dashboard(){
        return view('Admin.dashboard');
    }
}
