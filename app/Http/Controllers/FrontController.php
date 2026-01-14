<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Car;
use App\Models\ServicePackage;
use App\Models\Booking;
use App\Models\Facility;
use App\Models\Warranty;

class FrontController extends Controller
{
    // Halaman Beranda
    public function index()
    {
        // Hanya mengambil mobil yang belum terjual
        $cars = \App\Models\Car::where('status', 'tersedia')->get();
        return view('pages.index', compact('cars'));
    }

    // Halaman Beli Mobil (Katalog)
    public function katalog(Request $request)
    {
        $query = Car::query();

        // Logika Filter (Search, Type, Price) tetap dipertahankan
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $cars = $query->latest()->get();
        $cars = \App\Models\Car::where('status', 'tersedia')->latest()->get();

        // BARIS PENTING: Ambil daftar tipe unik untuk sidebar
        $types = Car::select('type')->distinct()->get();

        // PASTIKAN 'types' dimasukkan ke dalam compact
        return view('katalog', compact('cars', 'types'));
        return view('pages.katalog', compact('cars'));
    }

    // Menu Service
    public function servicePaket()
    {
        $packages = ServicePackage::all();
        return view('pages.paket', compact('packages'));
    }

    public function bookingService()
    {
        $packages = ServicePackage::all();
        return view('pages.booking', compact('packages'));
    }

    public function storeBooking(Request $request)
    {
        $request->validate([
            'service_type' => 'required',
            'booking_date' => 'required|date',
        ]);

        Booking::create([
            'user_id' => auth()->id(),
            'service_type' => $request->service_type,
            'booking_date' => $request->booking_date,
            'status' => 'PENDING'
        ]);

        return redirect()->back()->with('success', 'Booking berhasil dikirim!');
    }

    // Menu Bantuan
    public function helpFasilitas()
    {
        $facilities = Facility::all();
        return view('pages.fasilitas', compact('facilities'));
    }

    public function helpGaransi()
    {
        $warranties = Warranty::all();
        return view('pages.garansi', compact('warranties'));
    }

    public function helpLokasi()
    {
        return view('pages.lokasi');
    }

    public function helpUmum()
    {
        return view('pages.bantuan');
    }

    public function checkout($id)
    {
        $car = \App\Models\Car::findOrFail($id);

        // Simpan harga asli mobil ke variabel
        $hargaFix = $car->price;

        \App\Models\Transaction::create([
            'user_id'      => auth()->id(),
            'car_id'       => $car->id,
            'amount'       => $hargaFix, // WAJIB ADA
            'invoice_code' => 'INV-' . strtoupper(\Illuminate\Support\Str::random(10)),
            'status'       => 'PENDING'
        ]);

        return redirect()->route('home')->with('success', 'Berhasil! Harga: ' . $hargaFix);
    }

    public function show($id)
    {
        // Mengambil data mobil berdasarkan ID atau memunculkan error 404 jika tidak ada
        $car = Car::findOrFail($id);

        // Menampilkan halaman detail dengan data mobil tersebut
        return view('detail', compact('car'));
    }

    public function update(Request $request, $id)
    {
        $transaction = \App\Models\Transaction::findOrFail($id);
        $statusLama = $transaction->status;
        $statusBaru = $request->status;

        // Simpan perubahan status transaksi
        $transaction->update(['status' => $statusBaru]);

        // LOGIKA: Jika Admin menyetujui (SUCCESS)
        if ($statusBaru == 'SUCCESS') {
            $car = Car::find($transaction->car_id);
            if ($car) {
                $car->delete(); // Mobil hilang dari database dan website
            }
        }
        // LOGIKA: Jika dibatalkan atau kembali ke pending, mobil tetap ada di database

        return redirect()->back()->with('success', 'Status transaksi berhasil diperbarui.');
    }

    public function riwayat()
    {
        // Mengambil transaksi milik user yang login
        $transactions = \App\Models\Transaction::where('user_id', auth()->id())
            ->with('car')
            ->latest()
            ->get();

        return view('pages.riwayat', compact('transactions'));
    }

    public function uploadProof(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $transaction = \App\Models\Transaction::findOrFail($id);

        if ($request->hasFile('payment_proof')) {
            // Simpan file ke folder storage/app/public/proofs
            $file = $request->file('payment_proof');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/proofs', $filename);

            // Update database
            $transaction->update(['payment_proof' => $filename]);
        }

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diunggah. Tunggu konfirmasi admin.');
    }

    public function showOrder($id)
    {
        // Mengambil data transaksi milik user yang sedang login
        $transaction = \App\Models\Transaction::where('user_id', auth()->id())
            ->with('car')
            ->findOrFail($id);

        return view('pages.detail_order', compact('transaction'));
    }

    public function downloadInvoice($id)
    {
        $transaction = \App\Models\Transaction::with(['user', 'car'])->findOrFail($id);

        // Pastikan hanya pemilik transaksi yang bisa mendownload
        if ($transaction->user_id !== auth()->id()) {
            abort(403);
        }

        $pdf = Pdf::loadView('pages.invoice_pdf', compact('transaction'));
        return $pdf->download('Invoice-' . $transaction->invoice_code . '.pdf');
    }

    public function lokasiDealer()
    {
        return view('pages.lokasi');
    }
    public function hubungiKami()
    {
        return view('pages.hubungi_kami');
    }
}
