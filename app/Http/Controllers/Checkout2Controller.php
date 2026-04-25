<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Checkout2Controller extends Controller
{
    public function index()
    {
        return view('layouts.checkout2');
    }

     public function success()
    {
        return view('layouts.checkout-success2');
    }
}
