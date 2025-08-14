<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        //Nanti kita mengirimkan data jumlah record dan lain-lain.
        return view('admin.dashboard');
    }
}
