<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    // CREATE
    public function create(Request $req)
    {
        $data = Produk::create([
            'nama_produk' => $req->nama_produk,
            'kategori_id' => $req->kategori_id,
            'ukuran'      => $req->ukuran,
            'harga'       => $req->harga,
            'stok'        => $req->stok,
            'deskripsi'   => $req->deskripsi
        ]);

        return response()->json($data);
    }

    // READ
    public function read()
    {
        return response()->json(Produk::all());
    }

    // UPDATE
    public function update(Request $req, $id)
    {
        $data = Produk::find($id);
        $data->update([
            'nama_produk' => $req->nama_produk,
            'kategori_id' => $req->kategori_id,
            'ukuran'      => $req->ukuran,
            'harga'       => $req->harga,
            'stok'        => $req->stok,
            'deskripsi'   => $req->deskripsi
        ]);

        return response()->json($data);
    }

    // DELETE
    public function delete($id)
    {
        Produk::find($id)->delete();
        return response()->json(['message' => 'Produk dihapus']);
    }
}
