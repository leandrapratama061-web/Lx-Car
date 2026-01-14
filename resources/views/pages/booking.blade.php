@extends('layouts.main')

@section('title', 'Booking Service | Lx Car')

@section('content')
    <div class="container my-5">
        <div class="row bg-white shadow-lg rounded-4 overflow-hidden">

            <div class="col-md-7 p-5">
                <h2 class="fw-bold mb-4" style="font-family: 'Cinzel', serif;">Formulir Booking</h2>

                @if (session('success'))
                    <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i> {{ session('success') }}</div>
                @endif

                <form action="{{ route('booking.store') }}" method="POST">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label small text-muted fw-bold">NAMA LENGKAP</label>
                            <input type="text" class="form-control"
                                value="{{ auth()->check() ? auth()->user()->name : 'Tamu' }}" readonly
                                style="background-color: #f8f9fa;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted fw-bold">EMAIL</label>
                            <input type="text" class="form-control"
                                value="{{ auth()->check() ? auth()->user()->email : '-' }}" readonly
                                style="background-color: #f8f9fa;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-muted fw-bold">PILIH PAKET SERVICE</label>
                        <select name="service_type" class="form-select p-3" required>
                            <option value="" selected disabled>-- Silakan Pilih --</option>
                            @foreach ($packages as $pkg)
                                <option value="{{ $pkg->name }}">{{ $pkg->name }} (Rp
                                    {{ number_format($pkg->price, 0, ',', '.') }})</option>
                            @endforeach
                            <option value="Lainnya">Konsultasi / Kerusakan Lain</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small text-muted fw-bold">TANGGAL KEDATANGAN</label>
                        <input type="date" name="booking_date" class="form-control p-3" required>
                    </div>

                    @if (auth()->check())
                        <button type="submit" class="btn btn-dark w-100 py-3 fw-bold">KONFIRMASI BOOKING</button>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-warning w-100 py-3 fw-bold">LOGIN UNTUK BOOKING</a>
                    @endif
                </form>
            </div>

            <div class="col-md-5 d-none d-md-block"
                style="background: url('https://images.unsplash.com/photo-1597762692238-592534f28014?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80') center/cover;">
            </div>
        </div>
    </div>
@endsection
