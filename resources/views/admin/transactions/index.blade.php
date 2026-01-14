@extends('layouts.main')

@section('content')
    <div class="container py-5 mt-5">
        <h2 class="fw-bold mb-4" style="font-family: 'Cinzel', serif;">Kelola Transaksi Lx Car</h2>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <table class="table align-middle mb-0">
                <thead class="bg-dark text-white">
                    <tr>
                        <th class="p-3">INVOICE</th>
                        <th>PEMBELI</th>
                        <th>UNIT</th>
                        <th>BUKTI</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transactions as $trx)
                        <tr>
                            <td class="p-3 fw-bold">{{ $trx->invoice_code }}</td>
                            <td>{{ $trx->user->name }}</td>
                            <td>{{ $trx->car->name ?? 'Unit Terjual' }}</td>
                            <td>
                                @if ($trx->payment_proof)
                                    <a href="{{ asset('storage/proofs/' . $trx->payment_proof) }}" target="_blank"
                                        class="btn btn-sm btn-link">Lihat Foto</a>
                                @else
                                    <span class="text-muted small">Belum Unggah</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('transactions.update', $trx->id) }}" method="POST"
                                    class="d-flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm">
                                        <option value="PENDING" {{ $trx->status == 'PENDING' ? 'selected' : '' }}>PENDING
                                        </option>
                                        <option value="SUCCESS" {{ $trx->status == 'SUCCESS' ? 'selected' : '' }}>SUCCESS
                                        </option>
                                        <option value="CANCELLED" {{ $trx->status == 'CANCELLED' ? 'selected' : '' }}>
                                            CANCELLED</option>
                                    </select>
                                    <button type="submit" class="btn btn-dark btn-sm">Update</button>
                                </form>
                            </td>
                            <td>
                                <a href="https://wa.me/{{ $trx->user->phone }}" class="btn btn-success btn-sm"><i
                                        class="fab fa-whatsapp"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
