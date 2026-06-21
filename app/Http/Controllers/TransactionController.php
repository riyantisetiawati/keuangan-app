<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;

class TransactionController extends Controller
{
    // Menampilkan semua transaksi
    public function index()
    {
        $transactions = Transaction::all();
        return response()->json($transactions);
    }

    // Menyimpan transaksi baru
    public function store(Request $request)
    {
        $transaction = Transaction::create([
            'title' => $request->title,
            'amount' => $request->amount,
            'type' => $request->type,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Transaksi berhasil ditambahkan',
            'data' => $transaction
        ]);
    }

    // Menampilkan detail transaksi
    public function show($id)
    {
        $transaction = Transaction::find($id);
        return response()->json($transaction);
    }

    // Mengupdate transaksi
    public function update(Request $request, $id)
    {
        $transaction = Transaction::find($id);
        $transaction->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Transaksi berhasil diupdate',
            'data' => $transaction
        ]);
    }

    // Menghapus transaksi
    public function destroy($id)
    {
        $transaction = Transaction::find($id);
        $transaction->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Transaksi berhasil dihapus'
        ]);
    }
}
