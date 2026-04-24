<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CountersPageController extends Controller
{
    public function index(){
        return view('counters.index');
    }
}
