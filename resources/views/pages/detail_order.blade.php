@extends('layouts.main')

@section('title', 'Detail Pesanan | Lx Car')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-0" style="font-family: 'Cinzel', serif;">Detail Pesanan</h2>
                <p class="text-muted small">ID Transaksi: {{ $transaction->invoice_code }}</p>
            </div>
            <a href="{{ route('order.download', $transaction->id) }}" class="btn btn-danger rounded-pill px-4 shadow-sm">
                <i class="fas fa-file-pdf me-2"></i> Download Invoice
            </a>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <h5 class="fw-bold"><i class="fas fa-car me-2"></i> Unit Mobil</h5>
                        @if ($transaction->status == 'PENDING')
                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Menunggu Konfirmasi</span>
                        @elseif($transaction->status == 'SUCCESS')
                            <span class="badge bg-success px-3 py-2 rounded-pill">Transaksi Selesai</span>
                        @else
                            <span class="badge bg-danger px-3 py-2 rounded-pill">Dibatalkan</span>
                        @endif
                    </div>

                    <div class="row align-items-center">
                        <div class="col-md-4 mb-3 mb-md-0">
                            @if ($transaction->car && $transaction->car->image)
                                <img src="{{ asset('storage/' . $transaction->car->image) }}"
                                    class="img-fluid rounded-3 shadow-sm" alt="Unit">
                            @else
                                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center"
                                    style="height: 150px;">
                                    <i class="fas fa-car fa-3x text-secondary"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <h4 class="fw-bold mb-1">{{ $transaction->car->name ?? 'Unit Telah Terjual' }}</h4>
                            <p class="text-muted mb-2">Tipe: {{ $transaction->car->type ?? '-' }}</p>
                            <h5 class="text-primary fw-bold">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</h5>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold mb-3"><i class="fas fa-user me-2"></i> Informasi Pembeli</h5>
                    <div class="row">
                        <div class="col-sm-6 mb-2">
                            <small class="text-muted d-block">Nama Lengkap</small>
                            <span class="fw-bold">{{ auth()->user()->name }}</span>
                        </div>
                        <div class="col-sm-6 mb-2">
                            <small class="text-muted d-block">Alamat Email</small>
                            <span class="fw-bold">{{ auth()->user()->email }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <h5 class="fw-bold mb-3 text-center">Bukti Pembayaran</h5>
                    <hr class="mb-4">

                    @if ($transaction->payment_proof)
                        <div class="text-center">
                            <p class="small text-muted mb-3">Pratinjau Struk Transfer:</p>
                            <img src="{{ asset('storage/proofs/' . $transaction->payment_proof) }}"
                                class="img-fluid rounded shadow-sm mb-3 border" style="max-height: 300px;"
                                alt="Bukti Pembayaran">
                            <div class="alert alert-success py-2 small shadow-sm">
                                <i class="fas fa-check-circle me-1"></i> Bukti Berhasil Diunggah
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-file-invoice-dollar fa-4x text-light mb-3"></i>
                            <p class="text-muted small">Anda belum mengunggah bukti transfer untuk pesanan ini.</p>
                            <a href="{{ route('order.history') }}"
                                class="btn btn-outline-dark btn-sm rounded-pill px-4 mt-2">
                                Unggah Sekarang
                            </a>
                        </div>
                    @endif

                    <div class="mt-auto border-top pt-3">
                        <p class="small text-muted mb-0 text-center">Butuh bantuan? <a href="https://wa.me/6281234567890"
                                class="text-success text-decoration-none fw-bold">Hubungi Admin</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
