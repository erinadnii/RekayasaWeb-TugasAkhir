<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function store(Request $req)
    {
        $data = Kategori::create([
            'nama_kategori' => $req->nama_kategori,
            'keterangan'    => $req->keterangan
        ]);

        return response()->json($data);
    }

    public function read()
    {
        return response()->json(Kategori::all());
    }

    public function update(Request $req, $id)
    {
        $data = Kategori::find($id);
        $data->update([
            'nama_kategori' => $req->nama_kategori,
            'keterangan'    => $req->keterangan
        ]);

        return response()->json($data);
    }

    public function delete($id)
    {
        $data = Kategori::find($id)->delete();
        return response()->json(['message' => 'Kategori dihapus']);
    }
}
