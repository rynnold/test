<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip Rapat | SIMA HABATA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        .app-layout {
            display: flex;
            min-height: 100vh;
            
        }

        .content-area {
            width: calc(100% - 260px);
            animation: fadeSlideUp .7s cubic-bezier(.4, 0, .2, 1) both;
        }

        body {
            background-color: #d1d9e6 !important;
            color: #000000 !important;
            
        }

        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* supaya card kaya melayang gtu waktu di hover */
        .shadow-custom {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
            transition: all 0.3s ease;
        }

        .shadow-custom:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2) !important;
        }

        .card-profil-glass {
            background: rgba(255, 255, 255, 0.15) !important;

            /* blury*/
            backdrop-filter: blur(25px) saturate(180%);
            -webkit-backdrop-filter: blur(25px) saturate(180%);

            /* Border putih tipis sebagai aksen cahaya di pinggiran kaca */
            border: 1px solid rgba(255, 255, 255, 0.4) !important;
            border-radius: 25px !important;
            color: #000000 !important;
        }

        .card-soft-white {
            background-color: #f5f6f7 !important;
            border: 1px solid #b0bec5 !important;
            border-radius: 20px !important;
            color: #000000 !important;
        }

        .card-soft-white h5,
        .card-soft-white h2 {
            color: #000000 !important;
            font-weight: 800 !important;
        }

        .table-arsip-revisi {
            width: 100%;
            border-collapse: collapse !important;
            background-color: #ffffff !important;
            border: 1px solid #000000 !important;
        }

        .table-arsip-revisi thead th {
            background-color: #243b61 !important;
            color: #ffffff !important;
            border: 1px solid #000000 !important;
            padding: 15px !important;
            text-align: center;
        }

        .table-arsip-revisi tbody td {
            color: #000000 !important;
            border: 1px solid #000000 !important;
            padding: 12px !important;
        }

        .table-arsip-revisi tbody tr:nth-child(even) {
            background-color: #eceff1 !important;
        }
    </style>

</head>

<body>
    <div class="app-layout">
        <?php
        include('sidebar.php');
        ?>
        <main class="content-area p-4 ">
            <div class="container-fluid w-100">
                <div class="row g-4">

                    <div class="col-md-4">
                        <div class="card card-profil-glass p-4 mb-5 shadow-custom text-center">
                            <div class="mb-3">
                                <i class="bi bi-person-circle" style="font-size: 80px; color: #243b61;"></i>
                            </div>
                            <h5 class="fw-bold mb-4">Hadaina Silmi Damanik</h5>
                            <div class="text-start small">
                                <p class="mb-1"><strong>NIP :</strong> 0808008088823</p>
                                <p class="mb-1"><strong>Alamat :</strong> Jln. Pringgan No 220</p>
                                <p class="mb-0"><strong>No. Hp :</strong> 0823274383</p>
                            </div>
                        </div>


                        <div class="card card-soft-white p-4 shadow-custom">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="fw-bold">Kehadiran</h5>
                                <span class="small text-end">Dari 30<br>Rapat</span>
                            </div>
                            <div class="d-flex justify-content-center py-3">
                                <div style="width: 150px; height: 150px; border-radius: 50%; background: linear-gradient(180deg, #0f2027, #203a43, #2c5364 60%, #d1d5db 0); position: relative; display: flex; align-items: center; justify-content: center;">
                                    <div style="width: 100px; height: 100px; background: #fcfcfc; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-align: center; font-size: 14px; font-weight: bold; color: #000;">
                                        60%<br>Hadir
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="card card-soft-white p-3 shadow-custom d-flex flex-row align-items-center justify-content-between">
                                    <i class="bi bi-people fs-1" style="color: #243b61;"></i>
                                    <div class="text-end">
                                        <p class="mb-0 fw-semibold">Total Rapat</p>
                                        <h2 class="mb-0 fw-bold">30</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card card-soft-white p-3 shadow-custom d-flex flex-row align-items-center justify-content-between">
                                    <i class="bi bi-calendar-check fs-1" style="color: #243b61"></i>
                                    <div class="text-end">
                                        <p class="mb-0 fw-semibold">Jadwal Hari ini</p>
                                        <h2 class="mb-0 fw-bold">0</h2>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card card-soft-white p-4 shadow-custom" style="min-height: 450px;">
                            <h5 class="fw-bold mb-4"><i class="bi bi-clock-history me-2"></i> Histori Rapat</h5>
                            <div class="table-responsive">
                                <table class="table table-arsip-revisi align-middle">
                                    <thead>
                                        <tr>
                                            <th>Id Rapat</th>
                                            <th>Judul Rapat</th>
                                            <th>Tanggal</th>
                                            <th>Usn Notulen</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center fw-bold">1</td>
                                            <td>New SIMAS</td>
                                            <td class="text-center">12-02-25</td>
                                            <td>00812992712</td>
                                            <td class="text-center">
                                                <div class="dropdown">
                                                    <i class="bi bi-three-dots-vertical fs-5 cursor-pointer" data-bs-toggle="dropdown"></i>
                                                    <ul class="dropdown-menu dropdown-menu-end shadow">
                                                        <li><a class="dropdown-item text-danger fw-bold" href="#"><i class="bi bi-trash me-2"></i>Hapus</a></li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>&nbsp;</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>&nbsp;</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>&nbsp;</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </main>
    </div>
    <script>
        // Tunggu sampai dokumen selesai dimuat
        document.addEventListener('DOMContentLoaded', function() {


            const deleteButtons = document.querySelectorAll('.dropdown-item.text-danger');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();

                    // Tampilkan konfirmasi
                    const confirmDelete = confirm('Apakah Anda yakin ingin menghapus data rapat ini dari arsip?');

                    if (confirmDelete) {
                        // Cari baris (tr) terdekat dari tombol yang diklik
                        const row = this.closest('tr');

                        // Tambahkan efek transisi menghilang (opsional)
                        row.style.transition = "all 0.4s ease";
                        row.style.opacity = "0";
                        row.style.transform = "translateX(20px)";

                        // Hapus baris setelah animasi selesai (400ms)
                        setTimeout(() => {
                            row.remove();
                            alert('Data berhasil dihapus.');
                        }, 400);
                    }
                });
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <?php
    include('footer.php');
    ?>
</body>

</html>