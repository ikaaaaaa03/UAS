<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BalanceHistory;
use App\Models\BalanceModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinanceController extends Controller
{
    // Tampilan Dashboard untuk User
    public function index($user_id)
    {
        // Ambil saldo saat ini
        $balance = BalanceModel::where('user_id', $user_id)->first();

        // Ambil riwayat transaksi terbaru
        $histories = BalanceHistory::where('user_id', $user_id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('finance.dashboard', compact('balance', 'histories', 'user_id'));
    }

    public function deductBalance(Request $request)
    {
        // Validasi input dari API
        $request->validate([
            'user_id' => 'required',
            'amount' => 'required|numeric|min:1',
            'reference_id' => 'required' // ID Order dari Marketplace
        ]);

        // Gunakan DB Transaction agar jika satu gagal, semua batal (aman)
        return DB::transaction(function () use ($request) {
            $balance = BalanceModel::where('user_id', $request->user_id)->lockForUpdate()->first();

            if (!$balance || $balance->amount < $request->amount) {
                return response()->json(['message' => 'Saldo tidak cukup'], 400);
            }

            // 1. Potong Saldo
            $balance->decrement('amount', $request->amount);

            // 2. Catat Riwayat Transaksi (History)
            BalanceHistory::create([
                'user_id'      => $request->user_id,
                'type'         => 'credit', // credit = keluar
                'amount'       => $request->amount,
                'reference_id' => $request->reference_id, // ID Order dari Marketplace
                'description'  => 'Pembelian di Marketplace',
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Pembayaran Berhasil',
                'sisa_saldo' => $balance->amount
            ]);
        });
    }

    public function topupView($user_id)
    {
        return view('finance.topup', compact('user_id'));
    }

    public function processTopup(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'amount' => 'required|numeric|min:1000'
        ]);

        return DB::transaction(function () use ($request) {
            // 1. Update atau Buat saldo jika belum ada
            $balance = BalanceModel::firstOrCreate(
                ['user_id' => $request->user_id],
                ['amount' => 0]
            );

            $balance->increment('amount', $request->amount);

            // 2. Catat riwayat sebagai DEBIT (Masuk)
            BalanceHistory::create([
                'user_id' => $request->user_id,
                'type' => 'debit',
                'amount' => $request->amount,
                'description' => 'Top Up Saldo Mandiri',
                'reference_id' => 'TPUP-' . strtoupper(uniqid())
            ]);

            return redirect('/my-balance/' . $request->user_id)->with('success', 'Top Up Berhasil!');
        });
    }
}
