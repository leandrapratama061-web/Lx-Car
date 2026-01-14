@extends('layouts.main')

@section('content')
    <style>
        /* Background Gambar Mobil Mewah */
        .login-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            box-shadow: none;
        }

        .btn-luxury {
            background: white;
            color: black;
            font-weight: bold;
            border-radius: 0;
        }

        .btn-luxury:hover {
            background: #ddd;
        }
    </style>

    <section class="login-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="card login-card p-4 rounded-0 shadow-lg">
                        <div class="text-center mb-4">
                            <i class="fas fa-gem fa-3x mb-2"></i>
                            <h2 style="font-family: 'Cinzel', serif;">LX CAR</h2>
                            <p class="small text-uppercase">Luxury Experience</p>
                        </div>

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small">ALAMAT EMAIL</label>
                                <input type="email" name="email"
                                    class="form-control rounded-0 @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" required autofocus>
                                @error('email')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label small">KATA SANDI</label>
                                <input type="password" name="password"
                                    class="form-control rounded-0 @error('password') is-invalid @enderror" required>
                                @error('password')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="mb-3 d-flex justify-content-between align-items-center">
                                <div class="form-check">
                                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                                    <label class="form-check-label small" for="remember">Ingat Saya</label>
                                </div>
                                <a href="#" class="text-white small text-decoration-none">Lupa Sandi?</a>
                            </div>

                            <button type="submit" class="btn btn-luxury w-100 py-2 mb-3">MASUK KE AKUN</button>

                            <p class="text-center small mb-0">
                                Belum punya akun? <a href="{{ route('register') }}" class="text-white fw-bold">Daftar
                                    Sekarang</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
