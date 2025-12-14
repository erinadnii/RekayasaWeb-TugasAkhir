<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function create(Request $req)
    {
        $data = Pelanggan::create([
            'nama'    => $req->nama,
            'email'   => $req->email,
            'telepon' => $req->telepon,
            'alamat'  => $req->alamat
        ]);

        return response()->json($data);
    }

    public function read()
    {
        return response()->json(Pelanggan::all());
    }

    public function update(Request $req, $id)
    {
        $data = Pelanggan::findOrFail($id);

        $data->update([
            'nama'    => $req->nama,
            'email'   => $req->email,
            'telepon' => $req->telepon,
            'alamat'  => $req->alamat
        ]);

        return response()->json($data);
    }

    public function delete($id)
    {
        Pelanggan::findOrFail($id)->delete();

        return response()->json(['message' => 'Pelanggan dihapus']);
    }
}
