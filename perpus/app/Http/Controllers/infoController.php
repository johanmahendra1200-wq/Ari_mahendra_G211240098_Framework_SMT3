<?php

namespace App\Http\Controllers;

use App\Http\Illuminate\Http\Request;

class infoController extends Controller
{
    public function index()
    {
        return view('info',['progdi'=>$kd]);
    }
}
