<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    // view default Laravel Breeze
    public function index()
    {
        return view('dashboard');
    }
}
