<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

class Checkout1Controller extends Controller
{
    public function index()
    {
        // CONFIG MIDTRANS
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;

        // DATA TRANSAKSI (sementara hardcode dulu)
        $order_id = uniqid();

        $params = [
            'transaction_details' => [
                'order_id' => $order_id,
                'gross_amount' => 50000, // nanti bisa dari total cart
            ],
            'customer_details' => [
                'first_name' => 'User',
                'email' => 'user@gmail.com',
            ]
        ];

        $snapToken = Snap::getSnapToken($params);

        return view('layouts.checkout1', compact('snapToken'));
    }

    public function success()
    {
        return view('layouts.checkout-success');
    }
}