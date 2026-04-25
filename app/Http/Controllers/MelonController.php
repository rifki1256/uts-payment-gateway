<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MelonController extends Controller
{
    public function premium()
    {
        return view('layouts.MelonPremium');
    }
}