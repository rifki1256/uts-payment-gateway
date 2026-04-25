<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukApiController extends Controller
{
    // GET semua produk
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => Produk::all()
        ]);
    }

    // GET detail produk
    public function show($id)
    {
        $produk = Produk::findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $produk
        ]);
    }

    // POST tambah produk
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric'
        ]);

        $produk = Produk::create($request->all());

        return response()->json([
            'status' => 'success',
            'data' => $produk
        ], 201);
    }

    // PUT update produk
    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $produk->update($request->all());

        return response()->json([
            'status' => 'success',
            'data' => $produk
        ]);
    }

    // DELETE produk
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Produk berhasil dihapus'
        ]);
    }
}
