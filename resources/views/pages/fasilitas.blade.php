@extends('layouts.main')

@section('title', 'Fasilitas Dealer | Lx Car')

@section('content')
    <style>
        .facility-header {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1493238792015-1a419ae4ce61?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            padding: 100px 0;
            color: white;
            text-align: center;
        }

        .facility-card {
            border: none;
            border-radius: 0;
            overflow: hidden;
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: 0.4s;
        }

        .facility-card:hover {
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .facility-img-wrapper {
            height: 250px;
            overflow: hidden;
        }

        .facility-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s;
        }

        .facility-card:hover .facility-img-wrapper img {
            transform: scale(1.1);
        }
    </style>

    <header class="facility-header">
        <div class="container">
            <h1 class="display-4 fw-bold" style="font-family: 'Cinzel', serif;">Fasilitas Showroom</h1>
            <p class="lead opacity-75">Nikmati kenyamanan berkelas dunia di setiap sudut dealer Lx Car.</p>
        </div>
    </header>

    <div class="container py-5">
        <div class="row g-4">
            @forelse($facilities as $f)
                <div class="col-md-4">
                    <div class="card facility-card h-100">
                        <div class="facility-img-wrapper">
                            @if ($f->image)
                                <img src="{{ asset('storage/' . $f->image) }}" alt="{{ $f->name }}">
                            @else
                                <div class="bg-secondary h-100 d-flex align-items-center justify-content-center text-white">
                                    <i class="fas fa-image fa-3x"></i>
                                </div>
                            @endif
                        </div>
                        <div class="card-body p-4 text-center">
                            <h5 class="fw-bold mb-0" style="letter-spacing: 1px;">{{ $f->name }}</h5>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <h4 class="text-muted">Data fasilitas sedang disiapkan.</h4>
                </div>
            @endforelse
        </div>
    </div>

    <section class="py-5 bg-white">
        <div class="container text-center">
            <h2 class="fw-bold mb-4" style="font-family: 'Cinzel', serif;">Kunjungan Anda Sangat Berarti</h2>
            <p class="text-muted mb-5">Kami mengundang Anda untuk merasakan langsung pengalaman kemewahan di showroom kami.
            </p>
            <a href="{{ route('help.lokasi') }}" class="btn btn-dark rounded-0 px-5 py-3 fw-bold">KUNJUNGI KAMI HARI INI</a>
        </div>
    </section>
@endsection
