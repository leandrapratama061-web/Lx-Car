@extends('layouts.main')
@section('content')
    <style>
        /* Background Gambar Mobil Mewah Konsisten */
        .register-section {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 40px 0;
        }

        .register-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            border-radius: 0;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.25);
            color: white;
            box-shadow: none;
            border-color: rgba(255, 255, 255, 0.5);
        }

        .btn-luxury {
            background: white;
            color: black;
            font-weight: bold;
            border-radius: 0;
            letter-spacing: 1px;
        }

        .btn-luxury:hover {
            background: #f0f0f0;
            color: black;
        }
    </style>

    <section class="register-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card register-card p-4 shadow-lg">
                        <div class="text-center mb-4">
                            <i class="fas fa-gem fa-2x mb-2"></i>
                            <h2 style="font-family: 'Cinzel', serif;">LX CAR</h2>
                            <p class="small text-uppercase mb-0">Luxury Experience</p>
                            <hr class="bg-light opacity-25">
                            <h4 class="fw-bold">BUAT AKUN BARU</h4>
                        </div>

                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label small">NAMA LENGKAP</label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                                        required>
                                    @error('name')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small">ALAMAT EMAIL</label>
                                <input type="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"
                                    required>
                                @error('email')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small">KATA SANDI</label>
                                    <input type="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror" required>
                                    @error('password')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small">KONFIRMASI SANDI</label>
                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-luxury w-100 py-2 mt-2 mb-3">DAFTAR SEKARANG</button>

                            <p class="text-center small mb-0">
                                Sudah memiliki akun? <a href="{{ route('login') }}" class="text-white fw-bold">Masuk di
                                    sini</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
