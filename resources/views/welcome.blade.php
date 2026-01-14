<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lx Car | Luxury Diamond Dealer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Lato:wght@300;400;700&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Lato', sans-serif;
            background-color: #f3f4f6;
        }

        /* Navbar Styling */
        .navbar {
            background-color: #1a1a1a;
            /* Hitam Elegan */
            padding: 15px 0;
            border-bottom: 2px solid #4a4a4a;
        }

        /* Branding Lx Car */
        .navbar-brand {
            font-family: 'Cinzel', serif;
            /* Font Mewah */
            font-weight: 700;
            font-size: 1.8rem;
            color: #fff !important;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Logo Berlian - Warna Silver Lembut (Tidak Mencolok) */
        .brand-logo {
            color: #d1d5db;
            /* Silver Grey */
            font-size: 1.6rem;
        }

        /* Menu Links */
        .nav-link {
            color: #d1d5db !important;
            font-weight: 500;
            margin: 0 10px;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #fff !important;
        }

        /* Dropdown Menu (Fitur V) */
        .dropdown-menu {
            background-color: #262626;
            border: none;
            border-radius: 0;
            margin-top: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        .dropdown-item {
            color: #b0b0b0;
            padding: 10px 20px;
            transition: 0.2s;
        }

        .dropdown-item:hover {
            background-color: #333;
            color: #fff;
            padding-left: 25px;
            /* Efek geser */
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1552519507-da3b142c6e3d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            height: 600px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            margin-top: 76px;
        }

        /* Search Box */
        .search-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 15px;
            border-radius: 5px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: inline-block;
            margin-top: 30px;
        }

        .search-input {
            border: none;
            background: white;
            padding: 12px 20px;
            width: 350px;
            outline: none;
        }

        .search-btn {
            background: #d1d5db;
            color: #1a1a1a;
            border: none;
            padding: 12px 30px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .search-btn:hover {
            background: #fff;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid px-5">

            <a class="navbar-brand me-auto" href="{{ route('home') }}">
                <i class="fas fa-gem brand-logo"></i> Lx Car
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('katalog') }}">Beli Mobil</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="serviceDropdown" role="button"
                            data-bs-toggle="dropdown">
                            Service
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('service.paket') }}"><i
                                        class="fas fa-oil-can me-2"></i> Paket Perawatan</a></li>
                            <li><a class="dropdown-item" href="{{ route('service.booking') }}"><i
                                        class="fas fa-calendar-check me-2"></i> Booking Service</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="helpDropdown" role="button"
                            data-bs-toggle="dropdown">
                            Bantuan
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('help.fasilitas') }}"><i
                                        class="fas fa-couch me-2"></i> Fasilitas Dealer</a></li>
                            <li><a class="dropdown-item" href="{{ route('help.lokasi') }}"><i
                                        class="fas fa-map-marker-alt me-2"></i> Lokasi Dealer</a></li>
                            <li><a class="dropdown-item" href="{{ route('help.garansi') }}"><i
                                        class="fas fa-shield-alt me-2"></i> Informasi Garansi</a></li>
                            <li>
                                <hr class="dropdown-divider bg-secondary">
                            </li>
                            <li><a class="dropdown-item" href="{{ route('help.umum') }}"><i
                                        class="fas fa-question-circle me-2"></i> Pusat Bantuan</a></li>
                        </ul>
                    </li>

                </ul>
            </div>

            <div class="d-flex align-items-center">
                @auth
                    <div class="dropdown">
                        <a class="btn btn-outline-light btn-sm dropdown-toggle" href="#" role="button"
                            data-bs-toggle="dropdown">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @if (Auth::user()->role == 'admin')
                                <li><a class="dropdown-item" href="{{ route('cars.index') }}">Admin Dashboard</a></li>
                            @endif
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                        class="text-white text-decoration-none me-3 small text-uppercase">Masuk</a>
                    <a href="{{ route('register') }}"
                        class="btn btn-light btn-sm rounded-0 px-4 text-uppercase fw-bold">Daftar</a>
                @endauth
            </div>

        </div>
    </nav>

    <section class="hero-section">
        <div class="container">
            <h1 class="display-3 fw-bold mb-2" style="font-family: 'Cinzel', serif;">Elegansi Tanpa Batas</h1>
            <p class="lead text-light opacity-75">Dealer Resmi Mobil Mewah Pilihan Keluarga.</p>

            <form action="{{ route('home') }}" method="GET" class="search-container">
                <input type="text" name="search" class="search-input"
                    placeholder="Cari Koleksi Mobil (Contoh: Alphard)..." value="{{ request('search') }}">
                <button type="submit" class="search-btn">Cari</button>
            </form>
        </div>
    </section>

    <section id="katalog" class="py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="text-muted text-uppercase letter-spacing-2">Koleksi Eksklusif</h6>
                <h2 class="fw-bold" style="font-family: 'Cinzel', serif;">Showroom Lx Car</h2>
                <div style="width: 50px; height: 3px; background: #d1d5db; margin: 15px auto;"></div>
            </div>

            @if (session('success'))
                <div class="alert alert-success text-center">{{ session('success') }}</div>
            @endif

            <div class="row g-4">
                @forelse($cars as $car)
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div style="height: 250px; overflow: hidden; position: relative;">
                                @if ($car->image)
                                    <img src="{{ asset('storage/' . $car->image) }}"
                                        class="w-100 h-100 object-fit-cover" alt="{{ $car->name }}">
                                @else
                                    <div
                                        class="bg-secondary text-white w-100 h-100 d-flex align-items-center justify-content-center">
                                        No Image</div>
                                @endif
                                <span
                                    class="position-absolute bottom-0 start-0 bg-dark text-white px-3 py-1 small text-uppercase">{{ $car->type }}</span>
                            </div>
                            <div class="card-body text-center">
                                <h5 class="fw-bold mb-1">{{ $car->name }}</h5>
                                <p class="text-primary fw-bold">Rp {{ number_format($car->price, 0, ',', '.') }}</p>
                                <a href="{{ route('checkout', $car->id) }}"
                                    class="btn btn-outline-dark w-100 rounded-0 text-uppercase"
                                    onclick="return confirm('Proses pembelian unit ini?')">Lihat & Beli</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">Unit belum tersedia saat ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <footer class="bg-dark text-secondary py-5 border-top border-secondary">
        <div class="container text-center">
            <h4 class="text-white mb-4" style="font-family: 'Cinzel', serif;"><i
                    class="fas fa-gem text-muted me-2"></i> Lx Car</h4>
            <div class="d-flex justify-content-center gap-4 mb-4">
                <a href="#" class="text-secondary hover-white">Instagram</a>
                <a href="#" class="text-secondary hover-white">Facebook</a>
                <a href="#" class="text-secondary hover-white">WhatsApp</a>
            </div>
            <p class="small mb-0">&copy; {{ date('Y') }} Lx Car Dealer. Luxury Experience.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
