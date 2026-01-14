@extends('layouts.main')

@section('title', 'Riwayat Pesanan | Lx Car')

@section('content')
    <div class="container py-5 mt-5">
        <div class="mb-4">
            <h2 class="fw-bold" style="font-family: 'Cinzel', serif;">Riwayat Pesanan Anda</h2>
            <p class="text-muted">Pantau status pembayaran dan pengiriman unit mobil Anda.</p>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th class="p-3">KODE INVOICE</th>
                            <th>UNIT MOBIL</th>
                            <th>TANGGAL</th>
                            <th>STATUS</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $trx)
                            <tr>
                                <td class="p-3 fw-bold">{{ $trx->invoice_code }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="fw-bold">{{ $trx->car->name ?? 'Unit Dihapus' }}</span>
                                    </div>
                                </td>
                                <td>{{ $trx->created_at->format('d M Y') }}</td>
                                <td>
                                    @if ($trx->status == 'PENDING')
                                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mb-2">Menunggu
                                            Persetujuan</span>

                                        @if (!$trx->payment_proof)
                                            <form action="{{ route('order.upload', $trx->id) }}" method="POST"
                                                enctype="multipart/form-data" class="mt-2">
                                                @csrf
                                                <input type="file" name="payment_proof"
                                                    class="form-control form-control-sm mb-1" required>
                                                <button type="submit" class="btn btn-primary btn-sm w-100">Kirim
                                                    Bukti</button>
                                            </form>
                                        @else
                                            <p class="small text-success mt-1"><i class="fas fa-check"></i> Bukti sudah
                                                dikirim</p>
                                        @endif
                                    @elseif($trx->status == 'SUCCESS')
                                        <span class="badge bg-success px-3 py-2 rounded-pill">Selesai</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('order.show', $trx->id) }}"
                                        class="btn btn-dark btn-sm rounded-pill px-4 mb-2">
                                        <i class="fas fa-eye me-1"></i> Lihat Detail
                                    </a>

                                    <br>

                                    <a href="https://wa.me/6281234567890?text=Konfirmasi Invoice: {{ $trx->invoice_code }}"
                                        target="_blank" class="btn btn-outline-success btn-sm rounded-pill px-3">
                                        <i class="fab fa-whatsapp"></i> Chat Admin
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80"
                                        class="mb-3 opacity-25">
                                    <p class="text-muted">Anda belum memiliki riwayat pesanan.</p>
                                    <a href="{{ route('katalog') }}" class="btn btn-dark rounded-0 px-4">BELI MOBIL
                                        SEKARANG</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
