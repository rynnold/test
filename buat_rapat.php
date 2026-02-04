<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Rapat | SIMA HABATA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .form-wrapper {
            border-radius: 20px;
            padding: 40px;
            max-width: 1200px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.15) !important;
            backdrop-filter: blur(20px) !important;
            -webkit-backdrop-filter: blur(20px);
            border-radius: 25px !important;
            border: 1px solid rgba(255, 255, 255, 0.3) !important;
            box-shadow: 2px 5px 20px 0 rgba(0, 0, 0, 0.6);
        }

        /* INFO BOXES & INPUT */
        .info-box-grey {
            background-color: #bdc3c7;
            border-radius: 20px;
        }

        .custom-input-dark {
            border: 1.5px solid #000;
            border-radius: 10px;
        }

        .btn-navy {
            background-color: #1e2d3b;
            color: white;
            transition: all 0.4s ease;
        }
        .btn-navy:hover{
            transform: scale(0.9);
            filter: drop-shadow(0 12px 25px rgba(255, 255, 255, 0.35));
        }

        .btn-create {
            font-size: 1.2rem;
            padding: 12px 60px;
            background-color: #28a745;
        }

        /* MODAL STYLING */
        .bg-grey-modal {
            background: rgba(255, 255, 255, 0.15) !important;

            /* Efek Blur */
            backdrop-filter: blur(20px) !important;
            -webkit-backdrop-filter: blur(20px);

            border-radius: 25px !important;

            border: 1px solid rgba(255, 255, 255, 0.3) !important;
            box-shadow: 0 15px 35px 0 rgba(0, 0, 0, 0.1);
        }

        .bg-grey-modal h3,
        .bg-grey-modal label,
        .bg-grey-modal th,
        .bg-grey-modal td {
            color: #0a0c0e !important;
            font-weight: bold;
        }

        /* Styling Input di dalam Modal */
        .bg-dark-input,
        #inputCariPeserta {
            background-color: rgba(255, 255, 255, 0.3) !important;
            border: 1px solid rgba(0, 0, 0, 0.1) !important;
            color: #000 !important;
            border-radius: 12px;
            padding: 10px 15px;
        }

        .bg-dark-input::placeholder,
        #inputCariPeserta::placeholder {
            color: #555 !important;
        }

        /* Tabel Peserta di dalam modal */
        .table-transparent td {
            border-color: rgba(0, 0, 0, 0.05) !important;
            color: #000 !important;
        }

        /* Tombol +tambahkan */
        .btn-tambahkan {
            color: #0d6efd !important;
            text-decoration: none;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-tambahkan:hover {
            color: #000 !important;
            text-decoration: underline;
        }

        /*DROPDOWN NOTULEN & CLEAR BUTTON*/
        .dropdown-notulen {
            z-index: 1050;
            max-height: 200px;
            overflow-y: auto;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid #ddd;
            border-radius: 12px;
            margin-top: 5px;
        }

        #clearNotulen {
            transition: transform 0.2s, color 0.2s;
        }

        #clearNotulen:hover {
            transform: scale(1.2) translateY(-50%);
            color: #dc3545 !important;
        }


        /*BAGIAN FORM UTAMA*/
        .form-select-ruang{
            width: 50%;
            border-radius: 10px;
            height: 35px;
        }
        .if-no-ruangan {
            text-decoration: underline;
            color:#0d6efd;
            font-size: 13px;
            margin-left: 18px;
        }

        /* FADE SLIDE ANIMATION */
        .fade-slide {
            animation: fadeSlideUp .7s cubic-bezier(.4, 0, .2, 1) both;
        }

        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-item {
            opacity: 0;
            animation: fadeSlideUp .6s ease forwards;
        }

        .fade-item:nth-child(1) {
            animation-delay: .1s;
        }

        .fade-item:nth-child(2) {
            animation-delay: .2s;
        }

        .fade-item:nth-child(3) {
            animation-delay: .3s;
        }
        /* Pengaturan agar di Laptop tombol tidak memenuhi layar, tapi di HP tetap lebar penuh */
        @media (min-width: 768px) {
            .col-md-5 .btn-navy {
                width: fit-content !important; /* Tombol hanya selebar tulisannya di laptop */
                padding: 0 20px;
            }
        }

        /* Memastikan Select tetap cantik */
        .custom-input-dark {
            background-color: white !important;
        }
    </style>
</head>

<body class="app-layout">
    <div class="app-wrapper">
        <div class="d-flex">
            <div class="wrapper">
                <?php
                include('sidebar.php');
                ?>
                <main class="page-content fade-slide">
                    <main class="content-area w-100 p-4">
                        <div class="form-wrapper">
                            <h2 class="text-center fw-bold mb-5 mt-3">Create Meeting</h2>

                            <div class="container">
                                <div class="row g-5">
                                    <div class="col-md-7">
                                        <div class="mb-4">
                                            <label class="fw-bold mb-1">Judul Rapat</label>
                                            <input type="text" class="form-control custom-input-dark">
                                        </div>

                                        <div class="row mb-4">
                                            <div class="col-md-5">
                                                <label class="fw-bold mb-1">Tanggal / waktu mulai</label>
                                                <input type="datetime-local" class="form-control custom-input-dark">
                                            </div>
                                            <div class="col-md-2 d-flex align-items-end justify-content-center">
                                                <span class="fs-2 mb-1">-</span>
                                            </div>
                                            <div class="col-md-5">
                                                <label class="fw-bold mb-1">Tanggal / waktu selesai</label>
                                                <input type="datetime-local" class="form-control custom-input-dark">
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <label class="fw-bold">Add Peserta</label>
                                                <a href="#" class="text-primary small text-decoration-none fw-bold" data-bs-toggle="modal" data-bs-target="#modalAddPeserta">+ Add Peserta</a>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered border-dark text-center align-middle" id="tablePeserta">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Nama Peserta</th>
                                                            <th>Username</th>
                                                            <th>Lainnya</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                            <div class="text-end">
                                                <button class="btn btn-primary px-4">save</button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="mb-4">
                                            <label class="fw-bold mb-2 d-block">Ruang Rapat</label>
                                            
                                            <div class="d-flex flex-column gap-2">
                                                <select class="form-select custom-input-dark w-100" style="border-radius: 10px; height: 40px;">
                                                    <option selected disabled>Pilih Ruang Rapat</option>
                                                    <option>Comment Center</option>
                                                    <option>Garda</option>
                                                    <option>Aula</option>
                                                </select>

                                                <button class="btn btn-navy d-flex align-items-center justify-content-center gap-2 w-100" 
                                                        style="border-radius: 10px; height: 40px;"
                                                        data-bs-toggle="modal" data-bs-target="#modalCreateRoom">
                                                    <i class="bi bi-plus-circle"></i> Create Room
                                                </button>

                                                <div class="ps-1">
                                                    <a href="#" class="text-primary fw-bold" style="text-decoration: underline; font-size: 13px;">
                                                        ruangan tidak tersedia?
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <label class="fw-bold mb-1">Nama Notulen</label>
                                            <div class="position-relative">
                                                <input type="text" id="inputNotulen" class="form-control custom-input-dark" placeholder="cari nama notulen..." autocomplete="off">
                                                <i class="bi bi-x-circle-fill position-absolute end-0 top-50 translate-middle-y me-3 text-danger" id="clearNotulen" style="cursor:pointer; display:none;"></i>

                                                <div id="dropdownNotulen" class="list-group position-absolute w-100 shadow dropdown-notulen d-none">
                                                    <button type="button" class="list-group-item list-group-item-action">Altahaf Sandy</button>
                                                    <button type="button" class="list-group-item list-group-item-action">Raffa Al fatie</button>
                                                    <button type="button" class="list-group-item list-group-item-action">Hadaina Silmi</button>
                                                    <button type="button" class="list-group-item list-group-item-action">Rasyad Ahsan</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card bg-light p-3 border-0 shadow-sm rounded-4">
                                            <label class="fw-bold mb-3">Fasilitas yg dibutuhkan</label>
                                            <div class="row g-3">
                                                <div class="col-6 d-flex align-items-center gap-2"><input type="checkbox" class="form-check-input"> Monitor</div>
                                                <div class="col-6 d-flex align-items-center gap-2"><input type="checkbox" class="form-check-input"> Infokus</div>
                                                <div class="col-6 d-flex align-items-center gap-2"><input type="checkbox" class="form-check-input"> Sound</div>
                                                <div class="col-6 d-flex align-items-center gap-2"><input type="checkbox" class="form-check-input"> Colokan sambung</div>
                                                <div class="col-6 d-flex align-items-center gap-2"><input type="checkbox" class="form-check-input"> Kursi</div>
                                                <div class="col-6 d-flex align-items-center gap-2"><input type="checkbox" class="form-check-input"> Wifi</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center mt-5">
                                    <button class="btn btn-success rounded-pill px-5 py-2 fw-bold shadow">Create meeting</button>
                                </div>
                            </div>
                        </div>
                    </main>
                </main>
            </div>
        </div>
    </div>


    <!--MODAL TAMBAH RUANGAN-->
    <div class="modal fade" id="modalCreateRoom" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-grey-modal p-4 shadow-lg text-white">
                <h3 class="text-center fw-bold mb-4">Buat Ruangan</h3>
                <div class="mb-3">
                    <label class="fw-semibold mb-1">Nama Ruangan</label>
                    <input type="text" class="form-control bg-dark-input text-white border-0" placeholder="input nama ruangan">
                </div>
                <div class="mb-4">
                    <label class="fw-semibold mb-1">Lantai Ruangan</label>
                    <select class="form-select bg-dark-input text-dark border-0">
                        <option selected disabled>Lantai</option>
                        <option>1</option>
                        <option>2</option>
                        <option>3</option>
                        <option>4</option>
                        <option>5</option>
                    </select>
                </div>
                <div class="text-center">
                    <button class="btn btn-success px-4 rounded-pill fw-bold" style="background-color: #00e676; border: none;">create room</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalAddPeserta" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-grey-modal p-4 shadow-lg text-white">
                <div class="position-relative mb-4">
                    <input type="text" id="inputCariPeserta" class="form-control rounded-pill pe-5" placeholder="enter nama peserta..">
                    <i class="bi bi-search position-absolute end-0 top-50 translate-middle-y me-3 text-dark"></i>
                </div>
                <div class="table-responsive">
                    <table class="table table-borderless text-white align-middle" id="tablePilihanPeserta">
                        <thead class="border-bottom border-secondary">
                            <tr>
                                <th>Nama Peserta</th>
                                <th>Username</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Altahaf Sandy</td>
                                <td>009733301</td>
                                <td><span class="btn-tambahkan" onclick="tambahKeTabel('Altahaf Sandy', '009733301')">+tambahkan</span></td>
                            </tr>
                            <tr>
                                <td>Raffa Al fatie</td>
                                <td>008208112</td>
                                <td><span class="btn-tambahkan" onclick="tambahKeTabel('Raffa Al fatie', '008208112')">+tambahkan</span></td>
                            </tr>
                            <tr>
                                <td>Hadaina Silmi Damanik</td>
                                <td>0081595971</td>
                                <td><span class="btn-tambahkan" onclick="tambahKeTabel('Hadaina Silmi Damanik', '0081595971')">+tambahkan</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <script>
        // UNTUK NAMBAH PESERTA
        document.getElementById('inputCariPeserta').addEventListener('keyup', function() {
            let keyword = this.value.toLowerCase();
            let rows = document.querySelectorAll('#tablePilihanPeserta tbody tr');
            rows.forEach(row => {
                let nama = row.cells[0].innerText.toLowerCase();
                row.style.display = nama.includes(keyword) ? "" : "none";
            });
        });

        function tambahKeTabel(nama, username) {
            const tableBody = document.querySelector("#tablePeserta tbody");
            const row = `<tr><td>${nama}</td><td>${username}</td><td><span class="badge bg-danger px-3 py-2" style="cursor:pointer" onclick="this.closest('tr').remove()">delete</span></td></tr>`;
            tableBody.insertAdjacentHTML('beforeend', row);
            bootstrap.Modal.getInstance(document.getElementById('modalAddPeserta')).hide();
        }

        // 2. Logika Notulen Search & Clear (X)
        const inputNotulen = document.getElementById('inputNotulen');
        const dropdownNotulen = document.getElementById('dropdownNotulen');
        const clearNotulen = document.getElementById('clearNotulen');
        const listBtn = dropdownNotulen.getElementsByTagName('button');

        inputNotulen.addEventListener('keyup', function() {
            let val = this.value.toLowerCase();
            if (val.length > 0) {
                dropdownNotulen.classList.remove('d-none');
                clearNotulen.style.display = "block";
            } else {
                dropdownNotulen.classList.add('d-none');
                clearNotulen.style.display = "none";
            }
            for (let btn of listBtn) {
                btn.style.display = btn.innerText.toLowerCase().includes(val) ? "" : "none";
            }
        });

        for (let btn of listBtn) {
            btn.addEventListener('click', function() {
                inputNotulen.value = this.innerText;
                inputNotulen.readOnly = true;
                dropdownNotulen.classList.add('d-none');
            });
        }

        clearNotulen.addEventListener('click', function() {
            inputNotulen.value = "";
            inputNotulen.readOnly = false;
            this.style.display = "none";
            dropdownNotulen.classList.add('d-none');
        });

        document.addEventListener('click', (e) => {
            if (e.target !== inputNotulen) dropdownNotulen.classList.add('d-none');
        });
    </script>
    <br>
    <?php
    include('footer.php');
    ?>
</body>

</html>