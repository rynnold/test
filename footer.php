    <style>

        .footer-custom {
            background: linear-gradient(-90deg, #0f2027, #203a43, #2c5364);
            margin-top: auto;
            padding: 20px 0;
            position: relative;
            width: 100%;
            border-radius: 20px 20px 0 0;
            font-family: 'Segoe UI', sans-serif;
        }
        .text-secondary {
            color: rgba(255, 255, 255, 0.7) !important;
        }
        .text-warning {
            color: #ffd700 !important;
        }
        .border-secondary {
            border-color: rgba(255, 255, 255, 0.1) !important;
        }
        /* Tambahkan ini di dalam <style> pada footer.php */
        .footer-custom {
            overflow: hidden; /* Mencegah konten meluber */
        }

        @media (max-width: 768px) {
            .footer-custom .container {
                padding-left: 20px;
                padding-right: 20px;
            }
            .footer-custom .text-md-end {
                text-align: left !important; /* Rata kiri saat di HP */
                margin-top: 25px;
            }
            .footer-custom .col-md-4, .footer-custom .col-md-3 {
                width: 100%; /* Kolom jadi penuh di layar kecil */
            }
}
    </style>
    <footer class="footer-custom text-white pb-3 pt-5">
        <div class="container">
            <div class="row g-3 justify-content-between">

                <div class="col-md-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-square-fill text-warning me-2 fs-4"></i>
                        <h4 class="fw-bold mb-0">SIMA HABATA</h4>
                    </div>
                    <p class="small text-secondary mb-4">
                        Badan Pusat Statistik Provinsi Sumatera Utara. Platform ini dirancang khusus untuk otomasi manajemen rapat dan koordinasi internal sekretariat secara efisien.
                    </p>
                    <div class="small text-secondary">
                        <p class="mb-1"><i class="bi bi-geo-alt-fill text-warning me-2"></i> Jl. Asrama No. 179 Medan 20123, Indonesia</p>
                        <p class="mb-1"><i class="bi bi-telephone-fill text-warning me-2"></i> Telp (62-61) 8452343</p>
                        <p class="mb-1"><i class="bi bi-envelope-fill text-warning me-2"></i> Mailbox: pst1200@bps.go.id</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <h6 class="fw-bold mb-4 border-bottom d-inline-block pb-1">Info Web SIMA HABATA</h6>
                    <div class="small text-secondary">
                        <div class="d-flex align-items-start mb-3">
                            <i class="bi bi-info-circle-fill text-warning me-2 mt-1"></i>
                            <span>Sistem Informasi Manajemen Rapat (SIMA HABATA) digunakan untuk memantau permintaan rapat, ketersediaan ruangan, dan arsip notulensi.</span>
                        </div>
                        <div class="d-flex align-items-start">
                            <i class="bi bi-shield-lock-fill text-warning me-2 mt-1"></i>
                            <span>Akses terbatas hanya untuk pegawai internal BPS Provinsi Sumatera Utara melalui akun terverifikasi.</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 text-md-end">
                    <h6 class="fw-bold mb-4">Dukungan Sistem</h6>
                    <div class="small text-secondary">
                        <p class="mb-1">Versi Aplikasi: <span class="text-white">1.0.0-Stable</span></p>
                        <p class="mb-4">Pembaruan Terakhir: <br>07 Januari 2026</p>
                    </div>
                    <div class="bg-transparent p-2 d-inline-block rounded shadow-sm">
                        <a href="https://sumut.bps.go.id/id"><img src="assets/img/logo-bps.webp" alt="Logo BPS" style="height: 30px;"></a>
                    </div>
                </div>

            </div>

            <div class="text-center mt-5 pt-3 border-top border-secondary opacity-75">
                <p class="small text-secondary mb-0">
                    Hak Cipta &copy; 2026 <span class="text-white fw-bold">BADAN PUSAT STATISTIK</span>. Seluruh Hak Cipta Dilindungi.
                </p>
            </div>
        </div>
    </footer>
