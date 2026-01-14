@extends('layouts.main')

@section('content')
    <style>
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1500&q=80');
            background-size: cover;
            background-position: center;
            padding: 100px 0;
            color: white;
            text-align: center;
        }

        .car-card {
            transition: transform 0.3s;
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }

        .car-card:hover {
            transform: translateY(-10px);
        }

        .btn-luxury {
            background-color: #000;
            color: #fff;
            border-radius: 0;
            padding: 10px 25px;
            font-weight: bold;
        }
    </style>

    <div class="hero-section mb-5">
        <div class="container">
            <h1 class="display-3 fw-bold" style="font-family: 'Cinzel', serif;">ELEGANSI TANPA BATAS</h1>
            <p class="lead">Dealer Resmi Mobil Mewah Pilihan Keluarga.</p>

            <div class="row justify-content-center mt-4">
                <div class="col-md-8">
                    <form action="/katalog" method="GET" class="d-flex shadow-lg p-2 bg-white rounded">
                        <input type="text" name="query" class="form-control border-0 px-4"
                            placeholder="Cari Koleksi Mobil (Contoh: Alphard, Supra...)">
                        <button type="submit" class="btn btn-dark px-4 ms-2">CARI</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-4">
        <div class="text-center mb-5">
            <h6 class="text-muted text-uppercase ls-2">Koleksi Eksklusif</h6>
            <h2 class="fw-bold" style="font-family: 'Cinzel', serif;">SHOWROOM LX CAR</h2>
            <hr class="mx-auto" style="width: 80px; border-top: 3px solid #000;">
        </div>

        <div class="row g-4">
            @forelse($cars as $car)
                <div class="col-md-4">
                    <div class="card car-card shadow-sm h-100">
                        <div class="position-relative">
                            <span class="badge bg-dark position-absolute top-0 start-0 m-3 px-3 py-2 text-uppercase"
                                style="z-index: 10;">
                                {{ $car->type }}
                            </span>
                            <img src="{{ asset('storage/' . $car->image) }}" class="card-img-top"
                                style="height: 220px; object-fit: cover;" alt="{{ $car->name }}">
                        </div>
                        <div class="card-body text-center p-4">
                            <h4 class="fw-bold text-uppercase mb-1">{{ $car->name }}</h4>
                            <h5 class="text-primary fw-bold mb-4">Rp {{ number_format($car->price, 0, ',', '.') }}</h5>

                            <div class="d-grid">
                                <a href="/katalog/{{ $car->id }}" class="btn btn-outline-dark rounded-pill">LIHAT &
                                    BELI</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="fas fa-car-side fa-3x text-light mb-3"></i>
                    <p class="text-muted fs-5">Unit belum tersedia saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>

    @if (session('success'))
        <script>
            alert("{{ session('success') }}");
        </script>
    @endif
@endsection
