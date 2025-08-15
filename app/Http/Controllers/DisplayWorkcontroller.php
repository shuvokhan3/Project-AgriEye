<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DisplayWorkcontroller extends Controller
{
    public function HowItWork(){
        return view('pages.Work-page');
    }
}
