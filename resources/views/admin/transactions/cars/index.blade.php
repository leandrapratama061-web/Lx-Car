@extends('layouts.main')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">Kelola Data Mobil</h3>
            <a href="{{ route('cars.create') }}" class="btn btn-primary rounded-pill">
                <i class="fas fa-plus me-2"></i>Tambah Mobil
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-dark text-white">
                            <tr>
                                <th class="py-3 ps-4">Gambar</th>
                                <th class="py-3">Nama Mobil</th>
                                <th class="py-3">Harga</th>
                                <th class="py-3">Status</th>
                                <th class="py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cars as $car)
                                <tr>
                                    <td class="ps-4">
                                        <img src="{{ asset('storage/' . $car->image) }}" class="rounded-3"
                                            style="width: 80px; height: 50px; object-fit: cover;">
                                    </td>
                                    <td class="fw-bold">{{ $car->name }}</td>
                                    <td>Rp {{ number_format($car->price, 0, ',', '.') }}</td>
                                    <td>
                                        @if ($car->status == 'tersedia')
                                            <span class="badge bg-success">Tersedia</span>
                                        @else
                                            <span class="badge bg-secondary">Terjual</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="#" class="btn btn-sm btn-outline-warning me-1"><i
                                                class="fas fa-edit"></i></a>
                                        <form action="{{ route('cars.destroy', $car->id) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Yakin hapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i
                                                    class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="fas fa-car fa-2x mb-3 d-block"></i>
                                        Belum ada data mobil. Silakan tambah baru.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
