@extends('layouts.main')

@section('title', 'Lokasi | Lx Car')

@section('content')
    <div class="container-fluid p-0 overflow-hidden shadow-sm rounded-4">
        <div class="row g-0" style="height: calc(100vh - 100px);">

            <div class="col-md-4 p-5 bg-white overflow-auto border-end">
                <h2 class="fw-bold mb-4" style="font-family: 'Cinzel', serif;">Lokasi Lx Car</h2>

                <div class="card border-0 bg-light p-4 mb-4 rounded-3 shadow-sm">
                    <h5 class="fw-bold mb-2">Showroom Pusat Jakarta</h5>
                    <p class="small text-muted mb-3">Jl. Arteri Pondok Indah No. 51, Jakarta Selatan</p>
                    <hr class="my-3 opacity-25">
                    <p class="small mb-0 fw-bold">
                        <i class="fas fa-phone me-2 text-primary"></i> (021) 725-8000
                    </p>
                </div>

                <div class="card border-0 bg-light p-4 rounded-3 shadow-sm">
                    <h5 class="fw-bold mb-2">Lx Car Surabaya</h5>
                    <p class="small text-muted mb-0">Jl. Adityawarman No. 41, Surabaya</p>
                    <hr class="my-3 opacity-25">
                    <p class="small mb-0">
                        <i class="fas fa-clock me-2 text-primary"></i> 08.00 - 18.00 WIB
                    </p>
                </div>

                <div class="mt-5 pt-3">
                    <p class="x-small text-muted" style="font-size: 0.75rem;">
                        © 2026 Lx Car Dealer. Luxury Experience.
                    </p>
                </div>
            </div>

            <div class="col-md-8 bg-light">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126906.12648585672!2d106.71113214335937!3d-6.28784779999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f1ee3c23178d%3A0xc3f60505d529d10c!2sPorsche%20Centre%20Jakarta!5e0!3m2!1sid!2sid!4v1705200000000!5m2!1sid!2sid"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                </iframe>
            </div>

        </div>
    </div>
@endsection
