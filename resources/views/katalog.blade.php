@extends('layouts.main')

@section('title', 'Beli Mobil | Lx Car')

@section('content')
    <style>
        /* --- Page Header Styles --- */
        .page-header {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                url('https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            padding: 100px 0;
            color: white;
            text-align: center;
            border-bottom: 4px solid #d1d5db;
        }

        .page-header h1 {
            font-family: 'Cinzel', serif;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5);
        }

        /* --- Filter Box Styles --- */
        .filter-box {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid #f0f0f0;
            /* Membuat filter tetap terlihat saat scroll di desktop */
            position: sticky;
            top: 20px;
        }

        .filter-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
        }

        /* --- Car Card Styles --- */
        .car-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            background: #fff;
        }

        .car-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .card-img-wrapper {
            position: relative;
            overflow: hidden;
            height: 220px;
            /* Tinggi gambar tetap agar grid rapi */
        }

        .card-img-top {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* Mencegah gambar gepeng */
            transition: transform 0.5s ease;
        }

        .car-card:hover .card-img-top {
            transform: scale(1.05);
        }

        .type-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(0, 0, 0, 0.7);
            color: #fff;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            backdrop-filter: blur(4px);
            z-index: 2;
        }

        .price-tag {
            font-size: 1.1rem;
            font-weight: 800;
            color: #2c3e50;
        }

        .btn-pesan {
            background-color: #1a1a1a;
            color: white;
            transition: all 0.2s;
        }

        .btn-pesan:hover {
            background-color: #333;
            color: white;
        }
    </style>

    <header class="page-header mb-5">
        <div class="container">
            <h1 class="display-4 mb-2">Katalog Eksklusif</h1>
            <p class="lead mb-0 opacity-75">Temukan kendaraan impian yang sesuai dengan karakter Anda.</p>
        </div>
    </header>

    <div class="container pb-5">
        <div class="row">

            <div class="col-lg-3 mb-5">
                <div class="filter-box">
                    <form action="{{ route('katalog') }}" method="GET">
                        <div class="mb-4">
                            <h5 class="filter-title"><i class="fas fa-search me-2 text-secondary"></i> Pencarian</h5>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i
                                        class="fas fa-car text-muted"></i></span>
                                <input type="text" name="search" class="form-control border-start-0 ps-0"
                                    placeholder="Cari nama mobil..." value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5 class="filter-title"><i class="fas fa-filter me-2 text-secondary"></i> Kategori</h5>
                            <select name="type" class="form-select" onchange="this.form.submit()">
                                <option value="">Semua Tipe</option>
                                @foreach ($types as $type)
                                    <option value="{{ $type->type }}"
                                        {{ request('type') == $type->type ? 'selected' : '' }}>
                                        {{ $type->type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <h5 class="filter-title"><i class="fas fa-tag me-2 text-secondary"></i> Rentang Harga</h5>
                            <div class="row g-2">
                                <div class="col-12">
                                    <label class="form-label small text-muted">Minimum</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" name="min_price" class="form-control" placeholder="0"
                                            value="{{ request('min_price') }}">
                                    </div>
                                </div>
                                <div class="col-12 mt-2">
                                    <label class="form-label small text-muted">Maksimum</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" name="max_price" class="form-control" placeholder="Max"
                                            value="{{ request('max_price') }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-dark fw-bold py-2">
                                TERAPKAN FILTER
                            </button>
                            @if (request()->hasAny(['search', 'type', 'min_price', 'max_price']))
                                <a href="{{ route('katalog') }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-sync-alt me-1"></i> Reset Filter
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                    <span class="text-muted small">Menampilkan <strong>{{ $cars->count() }}</strong> unit tersedia</span>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light disabled border" type="button">Urutkan: Terbaru</button>
                    </div>
                </div>

                <div class="row g-4">
                    @forelse($cars as $car)
                        <div class="col-xl-4 col-md-6">
                            <div class="card car-card h-100">
                                <div class="card-img-wrapper">
                                    <span class="type-badge">{{ $car->type }}</span>
                                    <a href="{{ route('car.show', $car->id) }}" class="text-decoration-none">
                                        @if ($car->image)
                                            <img src="{{ asset('storage/' . $car->image) }}" class="card-img-top"
                                                alt="{{ $car->name }}">
                                        @else
                                            <div
                                                class="card-img-top bg-secondary d-flex align-items-center justify-content-center text-white">
                                                <i class="fas fa-camera fa-3x opacity-50"></i>
                                            </div>
                                        @endif
                                    </a>
                                </div>

                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold mb-1">
                                        <a href="{{ route('car.show', $car->id) }}" class="text-dark text-decoration-none">
                                            {{ $car->name }}
                                        </a>
                                    </h5>

                                    <p class="card-text text-muted small flex-grow-1">
                                        {{ Str::limit($car->description, 60) }}
                                    </p>

                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex justify-content-between align-items-end mb-3">
                                            <div class="text-muted small">Harga OTR</div>
                                            <div class="price-tag text-primary">
                                                Rp {{ number_format($car->price, 0, ',', '.') }}
                                            </div>
                                        </div>

                                        <a href="{{ route('checkout', $car->id) }}"
                                            onclick="return confirm('Lanjut ke pemesanan?')"
                                            class="btn btn-pesan w-100 rounded-3 py-2 fw-bold shadow-sm">
                                            <i class="fas fa-shopping-cart me-2"></i> PESAN SEKARANG
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="text-center py-5 bg-light rounded-3 border border-dashed">
                                <div class="mb-3 text-secondary">
                                    <i class="fas fa-search fa-4x opacity-25"></i>
                                </div>
                                <h4 class="fw-bold text-secondary">Unit Tidak Ditemukan</h4>
                                <p class="text-muted">Maaf, kriteria mobil yang Anda cari belum tersedia saat ini.</p>
                                <a href="{{ route('katalog') }}" class="btn btn-dark mt-2">
                                    <i class="fas fa-undo me-2"></i> Reset Pencarian
                                </a>
                            </div>
                        </div>
                    @endforelse
                </div>

                <div class="mt-5 d-flex justify-content-center">
                    {{-- {{ $cars->links() }} --}}
                </div>
            </div>

        </div>
    </div>
@endsection
