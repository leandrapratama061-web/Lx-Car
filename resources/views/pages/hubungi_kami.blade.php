@extends('layouts.main')

@section('content')
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="font-family: 'Cinzel', serif;">HUBUNGI KAMI</h2>
            <p class="text-muted">Kami siap membantu kebutuhan kendaraan mewah Anda.</p>
            <hr class="mx-auto" style="width: 60px; border-top: 3px solid #000;">
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center p-4 rounded-4">
                    <i class="fab fa-whatsapp fa-3x text-success mb-3"></i>
                    <h5 class="fw-bold">WhatsApp</h5>
                    <p class="small text-muted">Chat langsung dengan tim kami.</p>
                    <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-dark rounded-pill">KIRIM PESAN</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center p-4 rounded-4">
                    <i class="fas fa-envelope fa-3x text-primary mb-3"></i>
                    <h5 class="fw-bold">Email</h5>
                    <p class="small text-muted">Kirimkan pertanyaan resmi Anda.</p>
                    <a href="mailto:info@lxcar.com" class="btn btn-dark rounded-pill">KIRIM EMAIL</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center p-4 rounded-4">
                    <i class="fab fa-instagram fa-3x text-danger mb-3"></i>
                    <h5 class="fw-bold">Instagram</h5>
                    <p class="small text-muted">Ikuti pembaruan unit terbaru kami.</p>
                    <a href="https://instagram.com/lxcar_luxury" target="_blank" class="btn btn-dark rounded-pill">FOLLOW
                        US</a>
                </div>
            </div>
        </div>
    </div>
@endsection
