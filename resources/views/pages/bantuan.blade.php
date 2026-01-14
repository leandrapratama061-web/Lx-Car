@extends('layouts.main')

@section('title', 'Pusat Bantuan | Lx Car')

@section('content')
    <style>
        .help-header {
            background-color: #1a1a1a;
            padding: 80px 0;
            color: white;
            text-align: center;
            border-bottom: 3px solid #d1d5db;
        }

        .accordion-item {
            border: none;
            margin-bottom: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .accordion-button:not(.collapsed) {
            background-color: #f8f9fa;
            color: #000;
            box-shadow: none;
        }

        .accordion-button:focus {
            box-shadow: none;
            border-color: rgba(0, 0, 0, .125);
        }

        .contact-card {
            background: white;
            border-radius: 15px;
            border: 1px solid #eee;
            transition: 0.3s;
        }

        .contact-card:hover {
            border-color: #1a1a1a;
        }
    </style>

    <header class="help-header">
        <div class="container">
            <h1 class="fw-bold" style="font-family: 'Cinzel', serif;">Pusat Bantuan Lx Car</h1>
            <p class="lead opacity-75">Temukan solusi cepat untuk setiap pertanyaan Anda.</p>
        </div>
    </header>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h3 class="fw-bold mb-4" style="font-family: 'Cinzel', serif;">Pertanyaan Populer (FAQ)</h3>

                <div class="accordion" id="helpAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseOne">
                                Bagaimana cara menjadwalkan test drive?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#helpAccordion">
                            <div class="accordion-body text-muted">
                                Anda dapat menjadwalkan test drive melalui menu "Beli Mobil" dan memilih unit yang
                                diinginkan, atau hubungi konsultan kami melalui WhatsApp untuk jadwal instan.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseTwo">
                                Apakah tersedia layanan pengiriman unit ke luar kota?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#helpAccordion">
                            <div class="accordion-body text-muted">
                                Ya, Lx Car melayani pengiriman unit ke seluruh wilayah Indonesia menggunakan transporter
                                khusus yang aman dan berasuransi.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseThree">
                                Dokumen apa saja yang diperlukan untuk pembelian kredit?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#helpAccordion">
                            <div class="accordion-body text-muted">
                                Anda memerlukan KTP, Kartu Keluarga, NPWP, Slip Gaji 3 bulan terakhir, dan rekening koran.
                                Tim finance kami akan membantu seluruh proses administrasi Anda.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-5 p-5 contact-card text-center">
                    <h4 class="fw-bold mb-3">Masih butuh bantuan?</h4>
                    <p class="text-muted mb-4">Tim dukungan pelanggan kami siap melayani Anda 24/7.</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="https://wa.me/6281234567890" class="btn btn-dark rounded-0 px-4">HUBUNGI WHATSAPP</a>
                        <a href="{{ route('help.lokasi') }}" class="btn btn-outline-dark rounded-0 px-4">LOKASI DEALER</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
