<?php

namespace App\Http\Controllers;
use App\Models\Produk;

class AboutController extends Controller
{
    public function index()
    {
        return view('layouts.tentang');
    }

    
    
}
