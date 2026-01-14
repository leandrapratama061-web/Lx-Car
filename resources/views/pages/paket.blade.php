@extends('layouts.main')

@section('title', 'Paket Perawatan | Lx Car')

@section('content')
    <header class="text-center text-white py-5"
        style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1487754180451-c456f719a1fc?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center;">
        <div class="container py-5">
            <h1 class="display-4 fw-bold" style="font-family: 'Cinzel', serif;">Paket Perawatan Premium</h1>
            <p class="lead opacity-75">Jaga performa kendaraan Anda tetap prima.</p>
        </div>
    </header>

    <div class="container py-5">
        <div class="row g-4">
            @forelse($packages as $pkg)
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm" style="border-radius: 10px; overflow: hidden;">
                        <div class="bg-dark text-white p-3 text-center">
                            <h4 class="mb-0">{{ $pkg->name }}</h4>
                        </div>
                        <div class="card-body text-center p-4 d-flex flex-column">
                            <div class="mb-3">
                                <span class="h2 fw-bold">Rp {{ number_format($pkg->price, 0, ',', '.') }}</span>
                            </div>
                            <p class="text-muted flex-grow-1">{{ $pkg->description }}</p>
                            <hr>
                            <ul class="list-unstyled text-start small mb-4 mx-auto" style="max-width: 250px;">
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Teknisi Ahli</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Tools Modern</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Garansi Service</li>
                            </ul>
                            <a href="{{ route('service.booking') }}" class="btn btn-dark w-100 rounded-pill">Booking
                                Sekarang</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <div class="alert alert-info">Belum ada data paket perawatan.</div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
