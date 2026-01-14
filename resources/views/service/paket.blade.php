@extends('layouts.main')

@section('content')
    <div class="container-fluid py-4">
        <div class="mb-5">
            <h2 class="fw-bold" style="font-family: 'Cinzel', serif;">PAKET PERAWATAN EKSKLUSIF</h2>
            <p class="text-muted">Pilih layanan terbaik untuk menjaga performa kendaraan mewah Anda.</p>
            <hr style="width: 50px; border-top: 3px solid #000;">
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th class="py-3 ps-4">NAMA PAKET</th>
                            <th class="py-3">DETAIL LAYANAN</th>
                            <th class="py-3 text-center">ESTIMASI WAKTU</th>
                            <th class="py-3 text-end pe-4">HARGA</th>
                            <th class="py-3 text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold">LX Basic Care</div>
                                <span class="badge bg-secondary x-small">REGULER</span>
                            </td>
                            <td class="small text-muted">Ganti oli mesin, Cek rem, Cuci mobil, Scan sistem mesin.</td>
                            <td class="text-center">60 Menit</td>
                            <td class="text-end fw-bold pe-4">Rp 1.250.000</td>
                            <td class="text-center">
                                <a href="{{ route('booking.index') }}"
                                    class="btn btn-dark btn-sm rounded-pill px-3">BOOKING</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold">LX Premium Shield</div>
                                <span class="badge bg-primary x-small">POPULER</span>
                            </td>
                            <td class="small text-muted">Layanan Basic + Tune up, Cek AC, Balancing roda, Poles body ringan.
                            </td>
                            <td class="text-center">120 Menit</td>
                            <td class="text-end fw-bold pe-4">Rp 3.500.000</td>
                            <td class="text-center">
                                <a href="{{ route('booking.index') }}"
                                    class="btn btn-dark btn-sm rounded-pill px-3">BOOKING</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold">LX Royal Treatment</div>
                                <span class="badge bg-warning text-dark x-small">VIP SERVICE</span>
                            </td>
                            <td class="small text-muted">Layanan Premium + Coating keramik, Cek suspensi, Pembersihan
                                interior mendalam.</td>
                            <td class="text-center">1 Hari</td>
                            <td class="text-end fw-bold pe-4">Rp 7.800.000</td>
                            <td class="text-center">
                                <a href="{{ route('booking.index') }}"
                                    class="btn btn-dark btn-sm rounded-pill px-3">BOOKING</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 p-4 bg-light rounded-4">
            <div class="row align-items-center">
                <div class="col-md-1 text-center">
                    <i class="fas fa-info-circle fa-2x text-secondary"></i>
                </div>
                <div class="col-md-11">
                    <h6 class="fw-bold mb-1">Informasi Tambahan</h6>
                    <p class="small text-muted mb-0">Harga di atas adalah estimasi awal. Biaya akhir mungkin berubah
                        tergantung pada kondisi unit dan penggantian suku cadang tambahan.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
