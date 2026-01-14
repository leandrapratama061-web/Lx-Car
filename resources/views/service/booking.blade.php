@extends('layouts.main')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="bg-dark p-4 text-center">
                        <h3 class="text-white fw-bold" style="font-family: 'Cinzel', serif;">FORMULIR BOOKING SERVICE</h3>
                        <p class="text-secondary small mb-0">Pastikan unit Anda mendapatkan perawatan terbaik di LX CAR.</p>
                    </div>

                    <div class="card-body p-5">
                        <form id="bookingForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold small">NAMA LENGKAP</label>
                                    <input type="text" id="nama" class="form-control rounded-pill"
                                        placeholder="Masukkan nama Anda" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold small">NOMOR WHATSAPP</label>
                                    <input type="number" id="whatsapp" class="form-control rounded-pill"
                                        placeholder="Contoh: 0812..." required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small">TIPE MOBIL</label>
                                <input type="text" id="mobil" class="form-control rounded-pill"
                                    placeholder="Contoh: Toyota Supra / Alphard" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small">JENIS SERVICE</label>
                                <select id="jenis_service" class="form-select rounded-pill" required>
                                    <option value="" selected disabled>Pilih Layanan</option>
                                    <option value="LX Basic Care">LX Basic Care (Ganti Oli & Cek Rem)</option>
                                    <option value="LX Premium Shield">LX Premium Shield (Tune Up & AC)</option>
                                    <option value="LX Royal Treatment">LX Royal Treatment (VIP Service)</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold small">JADWAL KEDATANGAN</label>
                                <input type="date" id="tanggal" class="form-control rounded-pill" required>
                            </div>

                            <div class="d-grid">
                                <button type="button" onclick="showPaymentModal()"
                                    class="btn btn-dark btn-lg rounded-pill fw-bold">KIRIM PENDAFTARAN</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Pilih Metode Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <p class="text-muted small">Pilih salah satu metode untuk melanjutkan konfirmasi ke WhatsApp.</p>

                    <div class="d-grid gap-3">
                        <button onclick="redirectToWA('Transfer Bank')"
                            class="btn btn-outline-dark p-3 rounded-4 d-flex align-items-center justify-content-between">
                            <span><i class="fas fa-university me-3"></i> Transfer Bank</span>
                            <i class="fas fa-chevron-right small"></i>
                        </button>
                        <button onclick="redirectToWA('QRIS / E-Wallet')"
                            class="btn btn-outline-dark p-3 rounded-4 d-flex align-items-center justify-content-between">
                            <span><i class="fas fa-qrcode me-3"></i> QRIS / E-Wallet</span>
                            <i class="fas fa-chevron-right small"></i>
                        </button>
                        <button onclick="redirectToWA('Bayar di Tempat (Cash)')"
                            class="btn btn-outline-dark p-3 rounded-4 d-flex align-items-center justify-content-between">
                            <span><i class="fas fa-money-bill-wave me-3"></i> Bayar di Tempat (Cash)</span>
                            <i class="fas fa-chevron-right small"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showPaymentModal() {
            // Validasi sederhana
            const fields = ['nama', 'whatsapp', 'mobil', 'jenis_service', 'tanggal'];
            for (let field of fields) {
                if (!document.getElementById(field).value) {
                    alert('Harap isi semua data formulir terlebih dahulu.');
                    return;
                }
            }

            // Menampilkan Modal
            var myModal = new bootstrap.Modal(document.getElementById('paymentModal'));
            myModal.show();
        }

        function redirectToWA(metode) {
            const nama = document.getElementById('nama').value;
            const mobil = document.getElementById('mobil').value;
            const service = document.getElementById('jenis_service').value;
            const tanggal = document.getElementById('tanggal').value;

            const nomorAdmin = "6281234567890"; // Ganti dengan nomor WhatsApp Anda
            const pesan = `Halo Admin LX CAR, saya ingin konfirmasi Booking Service.%0A%0A` +
                `*Data Pelanggan:*%0A` +
                `- Nama: ${nama}%0A` +
                `- Mobil: ${mobil}%0A` +
                `- Layanan: ${service}%0A` +
                `- Jadwal: ${tanggal}%0A` +
                `- Metode Bayar: *${metode}*%0A%0A` +
                `Mohon segera diproses. Terima kasih.`;

            alert('Pendaftaran Berhasil! Kamu akan diarahkan ke WhatsApp untuk konfirmasi pembayaran.');
            window.open(`https://wa.me/${nomorAdmin}?text=${pesan}`, '_blank');
            location.reload(); // Reset halaman setelah kirim
        }
    </script>
@endsection
