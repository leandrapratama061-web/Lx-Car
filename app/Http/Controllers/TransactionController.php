<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // 1. Tampilkan Daftar Transaksi
    public function index()
    {
        // Mengambil semua data tanpa memfilter status agar tidak hilang saat di-update
        $transactions = \App\Models\Transaction::with(['user', 'car'])->latest()->get();
        return view('admin.transactions.index', compact('transactions'));
    }

    public function update(Request $request, $id)
    {
        $transaction = \App\Models\Transaction::findOrFail($id);

        // 1. Update status transaksi
        $transaction->update([
            'status' => $request->status
        ]);

        // 2. Jika status SUCCESS, ubah mobil menjadi terjual
        if ($request->status == 'SUCCESS') {
            $transaction->car->update([
                'status' => 'terjual'
            ]);
        }

        return redirect()->route('transactions.index')->with('success', 'Status diperbarui dan stok mobil telah dikunci.');
        return redirect()->back()->with('success', 'Status diperbarui dan mobil telah ditarik dari katalog.');
    }

    // 3. Hapus Transaksi
    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->delete();

        return redirect()->back()->with('success', 'Data transaksi dihapus.');
    }

    public function laporan()
    {
        // Ambil hanya transaksi yang SUCCESS
        $sales = \App\Models\Transaction::where('status', 'SUCCESS')->get();

        // Jumlahkan semua nilai di kolom amount
        $totalRevenue = \App\Models\Transaction::where('status', 'SUCCESS')->sum('amount');

        return view('admin.transactions.laporan', compact('sales', 'totalRevenue'));
    }

    public function grafik()
    {
        // Mengambil data pendapatan bulanan di tahun 2026
        $salesData = \App\Models\Transaction::where('status', 'SUCCESS')
            ->whereYear('updated_at', 2026)
            ->selectRaw('MONTH(updated_at) as month, SUM(amount) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Menyiapkan label bulan dan data nominal untuk grafik
        $labels = [];
        $data = [];

        for ($m = 1; $m <= 12; $m++) {
            $monthName = date('F', mktime(0, 0, 0, $m, 1));
            $labels[] = $monthName;

            $monthSales = $salesData->where('month', $m)->first();
            $data[] = $monthSales ? $monthSales->total : 0;
        }

        return view('admin.transactions.grafik', compact('labels', 'data'));
    }
}
