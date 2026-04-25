<?php

namespace App\Http\Controllers;

class AfterLoginController extends Controller
{
    public function index()
    {
        return view('layouts.afterlogin');
    }
}