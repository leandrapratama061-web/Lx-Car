@extends('layouts.main')

@section('content')
    <div class="container py-5 mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold" style="font-family: 'Cinzel', serif;">Laporan Penjualan 2026</h2>
            <button onclick="window.print()" class="btn btn-outline-dark rounded-0 px-4">CETAK LAPORAN</button>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <table class="table align-middle mb-0">
                <thead class="bg-dark text-white">
                    <tr>
                        <th class="p-3">TANGGAL</th>
                        <th>KODE INVOICE</th>
                        <th>PEMBELI</th>
                        <th class="text-end p-3">PENDAPATAN</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sales as $sale)
                        <tr>
                            <td>{{ $sale->updated_at->format('d M Y') }}</td>
                            <td>{{ $sale->invoice_code }}</td>
                            <td>{{ $sale->user->name }}</td>
                            <td class="text-end">Rp {{ number_format($sale->amount, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-light">
                    <tr>
                        <td colspan="3" class="text-end fw-bold p-3">TOTAL PENDAPATAN</td>
                        <td class="text-end p-3 fw-bold text-success" style="font-size: 1.2rem;">
                            Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection
