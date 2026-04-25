<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::with('produk')
            ->where('user_id', Auth::id())
            ->get();

        $total = $carts->sum(fn($c) => $c->qty * $c->price);

        return view('layouts.cart', compact('carts','total'));
    }

    public function addToCart($id_produk)
    {
        $produk = Produk::findOrFail($id_produk);

        $cart = Cart::where('user_id', Auth::id())
            ->where('id_produk', $id_produk)
            ->first();

        if ($cart) {
            $cart->qty += 1;
            $cart->save();
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'id_produk' => $id_produk,
                'qty' => 1,
                'price' => $produk->harga
            ]);
        }

        return redirect()->route('keranjang');
    }
}
