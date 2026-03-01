<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return "ini adalah halaman Dashboard Admin. View menyusul di minggu ke-3";
    }
}
