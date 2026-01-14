<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lx Car - Dashboard 2026</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #343a40;
            /* Warna gelap sidebar */
        }

        body {
            overflow-x: hidden;
            background-color: #f8f9fa;
        }

        #wrapper {
            display: flex;
            width: 100vw;
            transition: all 0.3s ease;
        }

        #sidebar-wrapper {
            min-width: var(--sidebar-width);
            max-width: var(--sidebar-width);
            background: var(--sidebar-bg);
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        #wrapper.toggled #sidebar-wrapper {
            margin-left: calc(-1 * var(--sidebar-width));
        }

        /* Branding Logo */
        .sidebar-heading {
            font-family: 'Cinzel', serif;
            font-size: 1.4rem;
            padding: 25px 20px;
            color: white;
            border-bottom: 1px solid #4b545c;
            text-decoration: none;
            display: block;
        }

        /* Navigasi Link */
        .nav-link {
            color: #c2c7d0;
            padding: 12px 20px;
            border-bottom: 1px solid #3d444b;
            font-size: 0.9rem;
            transition: 0.2s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .nav-link i {
            width: 25px;
        }

        /* Dropdown Sidebar */
        .dropdown-sidebar {
            background: #2c3136;
        }

        .dropdown-sidebar .nav-link {
            padding-left: 45px;
            border-bottom: none;
            font-size: 0.85rem;
        }

        #page-content-wrapper {
            width: 100%;
            min-width: 0;
        }

        .logout-btn {
            background: #dc3545;
            color: white;
            border: none;
            width: 100%;
            padding: 15px;
            text-align: left;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: #c82333;
        }
    </style>
</head>

<body>

    <div id="wrapper">
        <div id="sidebar-wrapper" class="d-flex flex-column">
            <a href="/" class="sidebar-heading text-center">
                <i class="fas fa-gem me-2"></i> LX CAR
            </a>

            @auth
                <div class="p-3 text-center border-bottom border-secondary">
                    @if (auth()->user()->profile_photo)
                        <img src="{{ asset('storage/profiles/' . auth()->user()->profile_photo) }}"
                            class="rounded-circle mb-2 shadow" style="width: 50px; height: 50px; object-fit: cover;">
                    @else
                        <i class="fas fa-user-circle fa-3x text-secondary mb-2"></i>
                    @endif
                    <div class="text-white small fw-bold d-block">{{ auth()->user()->name }}</div>
                    <a href="{{ route('profile.edit') }}" class="text-secondary x-small text-decoration-none"
                        style="font-size: 0.75rem;">Edit Akun</a>
                </div>
            @endauth

            <div class="nav flex-column mt-2">
                <a href="/" class="nav-link"><i class="fas fa-home me-2"></i> Beranda</a>
                <a href="/katalog" class="nav-link"><i class="fas fa-car me-2"></i> Beli Mobil</a>

                <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
                    href="#serviceSub">
                    <span><i class="fas fa-tools me-2"></i> Service</span>
                    <i class="fas fa-chevron-down small"></i>
                </a>
                <div class="collapse dropdown-sidebar" id="serviceSub">
                    <a href="{{ route('booking.index') }}" class="nav-link">Booking Service</a>

                    <a href="{{ route('paket.index') }}" class="nav-link">Paket Perawatan</a>
                </div>

                <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
                    href="#bantuanSub">
                    <span><i class="fas fa-question-circle me-2"></i> Bantuan</span>
                    <i class="fas fa-chevron-down small"></i>
                </a>
                <div class="collapse dropdown-sidebar" id="bantuanSub">
                    <a href="{{ route('bantuan.hubungi') }}" class="nav-link">Hubungi Kami</a>
                    <a href="/bantuan/lokasi-dealer" class="nav-link">Lokasi Dealer</a>
                    <a href="/bantuan/faq" class="nav-link">F.A.Q</a>
                </div>

                @if (Auth::check() && Auth::user()->role == 'admin')
                    <div class="p-2 px-3 mt-3 small text-secondary text-uppercase fw-bold" style="font-size: 0.7rem;">
                        Admin Panel</div>
                    <a href="{{ route('cars.index') }}" class="nav-link"><i class="fas fa-database me-2"></i> Data
                        Mobil</a>
                    <a href="{{ route('transactions.index') }}" class="nav-link"><i
                            class="fas fa-file-invoice-dollar me-2"></i> Data Transaksi</a>
                    <a href="{{ route('admin.laporan') }}" class="nav-link"><i class="fas fa-book me-2"></i> Laporan
                        Penjualan</a>
                    <a href="{{ route('admin.grafik') }}" class="nav-link"><i class="fas fa-chart-line me-2"></i>
                        Grafik
                        Penjualan</a>
                @endif
            </div>

            <div class="mt-auto">
                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout-btn border-top border-secondary">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </button>
                    </form>
                @else
                    <a href="/login" class="nav-link text-center bg-primary text-white">LOGIN</a>
                @endauth
            </div>
        </div>

        <div id="page-content-wrapper">
            <nav class="navbar navbar-light bg-white shadow-sm px-4 py-3">
                <button class="btn btn-dark btn-sm" id="menu-toggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="ms-auto d-flex align-items-center">
                    <span class="text-muted small me-3">Tahun Operasional: 2026</span>
                    <i class="fas fa-bell text-secondary"></i>
                </div>
            </nav>

            <section class="content p-4">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </section>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $("#menu-toggle").click(function(e) {
            e.preventDefault();
            $("#wrapper").toggleClass("toggled");
        });
    </script>
</body>

</html>
