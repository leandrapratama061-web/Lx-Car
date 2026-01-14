@extends('layouts.main')

@section('title', $car->name . ' | Lx Car Detail')

@section('content')
    <div class="container py-5 mt-5">
        <div class="row bg-white shadow-lg rounded-4 overflow-hidden">

            <div class="col-lg-7 p-0">
                @if ($car->image)
                    <img src="{{ asset('storage/' . $car->image) }}" class="img-fluid w-100 h-100"
                        style="object-fit: cover; min-height: 500px;" alt="{{ $car->name }}">
                @else
                    <div class="bg-secondary text-white h-100 d-flex align-items-center justify-content-center">
                        <i class="fas fa-image fa-5x"></i>
                    </div>
                @endif
            </div>

            <div class="col-lg-5 p-5">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb small text-uppercase">
                        <li class="breadcrumb-item"><a href="{{ route('katalog') }}" class="text-dark">Katalog</a></li>
                        <li class="breadcrumb-item active">{{ $car->type }}</li>
                    </ol>
                </nav>

                <h1 class="fw-bold mb-2" style="font-family: 'Cinzel', serif;">{{ $car->name }}</h1>
                <h3 class="text-primary fw-bold mb-4">Rp {{ number_format($car->price, 0, ',', '.') }}</h3>

                <hr class="mb-4">

                <h5 class="fw-bold mb-3"><i class="fas fa-info-circle me-2"></i> Spesifikasi Unit</h5>
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded">
                            <small class="text-muted d-block text-uppercase">Tipe Body</small>
                            <span class="fw-bold">{{ $car->type }}</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded">
                            <small class="text-muted d-block text-uppercase">Kondisi</small>
                            <span class="fw-bold">Premium Inspected</span>
                        </div>
                    </div>
                </div>

                <h5 class="fw-bold mb-3">Deskripsi Kendaraan</h5>
                <p class="text-muted mb-5" style="line-height: 1.8;">
                    {{ $car->description }}
                </p>

                <div class="d-grid gap-3">
                    <a href="{{ route('checkout', $car->id) }}" class="btn btn-dark btn-lg rounded-0 fw-bold py-3 shadow"
                        onclick="return confirm('Lanjutkan ke proses pemesanan?')">
                        PESAN UNIT INI SEKARANG
                    </a>
                    <a href="https://wa.me/6281234567890?text=Halo Lx Car, saya tertarik dengan mobil {{ $car->name }}"
                        target="_blank" class="btn btn-outline-success btn-lg rounded-0 fw-bold py-3">
                        <i class="fab fa-whatsapp me-2"></i> TANYA VIA WHATSAPP
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
