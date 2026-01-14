@extends('layouts.main')

@section('title', 'Informasi Garansi | Lx Car')

@section('content')
    <style>
        .warranty-header {
            background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)), url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            padding: 100px 0;
            color: white;
            text-align: center;
        }

        .warranty-card {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
            background: white;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .warranty-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .icon-circle {
            width: 80px;
            height: 80px;
            background: #f3f4f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: #1a1a1a;
            font-size: 2rem;
        }
    </style>

    <header class="warranty-header">
        <div class="container">
            <h1 class="display-4 fw-bold" style="font-family: 'Cinzel', serif;">Proteksi Eksklusif Lx Car</h1>
            <p class="lead opacity-75">Ketenangan Anda adalah komitmen utama kami melalui jaminan kualitas terbaik.</p>
        </div>
    </header>

    <div class="container py-5">
        <div class="row g-4 justify-content-center">
            @forelse($warranties as $w)
                <div class="col-md-6 col-lg-4">
                    <div class="card warranty-card h-100 p-4 text-center">
                        <div class="icon-circle">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4 class="fw-bold mb-2">{{ $w->type }}</h4>
                        <div class="badge bg-dark rounded-pill px-4 py-2 mb-3">{{ $w->duration_months }} Bulan Perlindungan
                        </div>
                        <p class="text-muted small mb-0">{{ $w->terms }}</p>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="fas fa-info-circle fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">Data garansi belum tersedia.</h4>
                </div>
            @endforelse
        </div>
    </div>

    <section class="bg-white py-5 mt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="fw-bold mb-4" style="font-family: 'Cinzel', serif;">Layanan Klaim Mudah</h2>
                    <p class="text-muted">Proses klaim garansi di Lx Car dirancang tanpa hambatan. Anda cukup membawa buku
                        servis dan unit kendaraan ke bengkel resmi kami.</p>
                    <a href="{{ route('help.lokasi') }}" class="btn btn-dark rounded-0 px-4 py-2">CARI LOKASI DEALER</a>
                </div>
                <div class="col-md-6">
                    <img src="https://images.unsplash.com/photo-1597762692238-592534f28014?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        class="img-fluid rounded-4 shadow" alt="Klaim Garansi">
                </div>
            </div>
        </div>
    </section>
@endsection
