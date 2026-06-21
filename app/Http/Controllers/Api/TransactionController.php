<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;

class TransactionController extends Controller
{
    // 🔹 Ambil semua transaksi
    public function index()
    {
        $transactions = Transaction::all();
        return response()->json($transactions);
    }

    // 🔹 Tambah transaksi baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'type' => 'required|string',
        ]);

        $transaction = Transaction::create([
            'title' => $request->title,
            'amount' => $request->amount,
            'type' => $request->type,
        ]);

        return response()->json($transaction, 200);
    }

    // 🔹 Update transaksi
    public function update(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->update($request->all());
        return response()->json($transaction, 200);
    }

    // 🔹 Hapus transaksi
    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->delete();
        return response()->json(['message' => 'Transaksi berhasil dihapus'], 200);
    }

    // 🔹 Ringkasan laporan
    public function summary()
    {
        $pemasukan = Transaction::where('type', 'pemasukan')->sum('amount');
        $pengeluaran = Transaction::where('type', 'pengeluaran')->sum('amount');
        $saldo = $pemasukan - $pengeluaran;

        return response()->json([
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
            'saldo' => $saldo,
        ]);
    }
}
