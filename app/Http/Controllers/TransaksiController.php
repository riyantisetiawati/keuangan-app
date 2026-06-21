<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class TransaksiController extends Controller
{
    public function index()
    {
        return Transaksi::all();
    }

    public function store(Request $request)
    {
        $transaksi = Transaksi::create([
            'judul' => $request->judul,
            'jumlah' => $request->jumlah,
        ]);
        return response()->json($transaksi, 201);
    }

    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::find($id);
        $transaksi->update([
            'judul' => $request->judul,
            'jumlah' => $request->jumlah,
        ]);
        return response()->json($transaksi, 200);
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::find($id);
        $transaksi->delete();
        return response()->json(['message' => 'Transaksi dihapus'], 200);
    }
}
