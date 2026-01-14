@extends('layouts.admin')

@section('content')
    <div class="card mt-3">
        <div class="card-header bg-dark">
            <h3 class="card-title text-white"><i class="fas fa-shopping-cart"></i> Data Transaksi Masuk</h3>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No Invoice</th>
                        <th>Pembeli</th>
                        <th>Mobil</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transactions as $trx)
                        <tr>
                            <td>#{{ $trx->invoice_code }}</td>
                            <td>{{ $trx->user->name }}</td>
                            <td>{{ $trx->car->name }}</td>
                            <td>Rp {{ number_format($trx->car->price, 0, ',', '.') }}</td>
                            <td>
                                @if ($trx->status == 'PENDING')
                                    <span class="badge badge-warning">PENDING</span>
                                @elseif($trx->status == 'LUNAS')
                                    <span class="badge badge-success">LUNAS</span>
                                @else
                                    <span class="badge badge-danger">BATAL</span>
                                @endif
                            </td>
                            <td>{{ $trx->created_at->format('d M Y') }}</td>
                            <td>
                                <form action="{{ route('transactions.update', $trx->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="form-control form-control-sm d-inline w-auto"
                                        onchange="this.form.submit()">
                                        <option value="PENDING" {{ $trx->status == 'PENDING' ? 'selected' : '' }}>Pending
                                        </option>
                                        <option value="LUNAS" {{ $trx->status == 'LUNAS' ? 'selected' : '' }}>Lunas
                                        </option>
                                        <option value="BATAL" {{ $trx->status == 'BATAL' ? 'selected' : '' }}>Batal
                                        </option>
                                    </select>
                                </form>

                                <form action="{{ route('transactions.destroy', $trx->id) }}" method="POST"
                                    class="d-inline" onsubmit="return confirm('Hapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
