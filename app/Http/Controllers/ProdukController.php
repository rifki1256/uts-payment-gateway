<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    // TAMPIL DATA
    public function index()
    {
        $produk = Produk::all();
        return view('produk.index', compact('produk'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('produk.create');
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
        ]);

        Produk::create([
            'nama_produk' => $request->nama_produk,
            'deskripsi'   => $request->deskripsi,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'kategori'    => $request->kategori,
            'tanggal_ditambahkan' => now()
        ]);

        return redirect()->route('produk.index')->with('success','Produk berhasil ditambahkan');
    }

    // FORM EDIT
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('produk.edit', compact('produk'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $produk->update([
            'nama_produk' => $request->nama_produk,
            'deskripsi'   => $request->deskripsi,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'kategori'    => $request->kategori,
        ]);

        return redirect()->route('produk.index')->with('success','Produk berhasil diupdate');
    }

    // HAPUS DATA
    public function destroy($id)
    {
        Produk::destroy($id);
        return redirect()->route('produk.index')->with('success','Produk berhasil dihapus');
    }
}