<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;

class DashboardController extends Controller
{
    public function dashboard() 
    {
        
            return view('admin.home');
    }
}
