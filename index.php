<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMA HABATA – Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        body {
            background-color: #d1d9e6 !important;
            overflow-x: hidden;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        .poppins-semibold {
            font-family: "Poppins", sans-serif;
            font-weight: 600;
            font-style: normal;
        }

        /* konten*/
        .content {
            z-index: 1;
            flex: 1;
            padding: 0px 28px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-size: 20px;
        }

        /* calendar */
        .calendar-table {
            width: 100%;
            table-layout: fixed;
        }

        .calendar-table th {
            font-family: "Poppins", sans-serif;
            background-color: #fff;
            font-size: 13px;
            border-bottom: 2px solid #000;
        }

        .calendar-table td {
            height: 90px;
            vertical-align: top;
            font-weight: bold;
            position: relative;
            padding: 5px;
            overflow: hidden;
        }

        .event-tag {
            font-size: 12px;
            padding: 3px;
            margin-top: 3px;
            border-radius: 5px;
            color: white;
            background-color: #225c92ff;
            text-align: center;
            transition: all 0.4s ease;
        }

        .event-tag:hover {
            transform: scale(0.9);
            filter: drop-shadow(0 12px 25px rgba(255, 255, 255, 0.35));
        }

        /*UNTUK ANIMASI TAG*/
        @keyframes slideFadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .spinner-grow {
            margin-left: 90px;
            position: absolute;
            opacity: 0.95;
            animation: spinner-grow 0.50s linear infinite, pulseGlow 1.8s ease-in-out infinite;
        }

        /*ANIMASI SPINNERS*/
        @keyframes pulseGlow {
            0% {
                transform: scale(0.9);
                filter: drop-shadow(0 0 0 rgba(0, 0, 0, 0));
                opacity: 0.6;
            }

            50% {
                transform: scale(1.15);
                filter: drop-shadow(0 0 10px currentColor);
                opacity: 1;
            }

            100% {
                transform: scale(0.9);
                filter: drop-shadow(0 0 0 rgba(0, 0, 0, 0));
                opacity: 0.6;
            }
        }

        .tag-yellow {
            color: #f6c23e;
        }

        .tag-success {
            color: #27c507ff;
        }

        /* event badge */
        .event {
            margin-top: 6px;
            padding: 4px 8px;
            background: var(--accent);
            color: #fff;
            border-radius: 8px;
            font-size: 11px;
            display: inline-block;
        }

        .kartu {
            display: flex;
            flex-wrap: wrap;      /* KUNCI: Supaya card otomatis turun ke bawah saat layar sempit */
            gap: 20px;            /* Jarak antar card yang wajar (sebelumnya 230px terlalu jauh) */
            width: 100%;
            margin: 40px 0 30px 0;
            justify-content: center; /* Membuat card rata tengah di layar kecil */
        }

        .card1, .card2 {
            flex: 1 1 350px;      /* Ukuran dasar 350px, tapi bisa membesar/mengecil fleksibel */
            max-width: 100%;      /* Supaya card tidak meluber keluar layar HP */
            display: flex;
        }

        .card1 .card, 
        .card2 .card {
            border-radius: 15px;
            width: 100%;          /* KUNCI: Sebelumnya 150% bikin card terpotong, ganti ke 100% */
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), 
                        box-shadow 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card1:hover .card,
        .card2:hover .card {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15) !important;
        }

        .card-body label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        @keyframes cardReveal {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /*CARD1*/

        .card1 input {
            border: none;
            background: transparent;
            cursor: default;
            padding-top: 10px;
        }

        .card1 input:focus {
            outline: none;
        }

        .btn-detail a {
            background-color: #16d33fff;
            padding: 7px 25px;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            font-size: small;
            transition: all 0.4s ease;
        }

        .btn-qr a {
            background: #000000b4;
            padding: 7px 25px;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            font-size: small;
            transition: all 0.4s ease;
        }

        .btn-qr:hover, .btn-detail:hover {
            transform: scale(0.9);
            filter: drop-shadow(0 12px 25px rgba(255, 255, 255, 0.35));
        }

        .tombol{
            justify-content: center;
            margin-top: 12px;
            border: none;
            background: transparent;
        }

        .tombol button:focus {
            outline: none;
        }

        /*CARD2*/
        .card2 input {
            border: none;
            background: transparent;
            cursor: default;
            padding-top: 10px;
        }

        .card2 input:focus {
            outline: none;
        }

        /* responsiv layar*/
        @media(max-width:900px) {
            .sidebar {
                width: 220px
            }
        }

        .fade-slide {
            animation: fadeSlideUp .7s cubic-bezier(.4, 0, .2, 1) both;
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
    </style>
</head>

<body>

    <div class="wrapper">
        <?php
        include('sidebar.php');
        ?>

        <!--KALENDER-->
        <main class="content">
            <div class="fade-slide mt-4">

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h4 class="fw-bold mb-0">JANUARI 2026</h4>
                    <i class="bi bi-gear fs-4 text-muted" style="cursor: pointer;"></i>
                </div>

                <div class="card border-0 shadow-sm mb-2">
                    <div class="table-responsive">
                        <table class="table table-bordered calendar-table mb-0">
                            <thead>
                                <tr class="text-center">
                                    <th>SUN</th>
                                    <th>MON</th>
                                    <th>TUE</th>
                                    <th>WED</th>
                                    <th>THU</th>
                                    <th>FRI</th>
                                    <th>SAT</th>
                                </tr>
                            </thead>
                            <tbody id="calendar-body"></tbody>
                        </table>
                    </div>
                </div>
            </div>


            <div class="kartu fade-slide">
                <div class="card1">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="fw-bold">Rapat Mendatang</h4>
                            <form action="">
                                <label for="">Judul:
                                    <input type="text" readonly>
                                </label>
                                <label for="">Waktu:
                                    <input type="text" readonly>
                                </label>
                                <label for="">Ruangan:
                                    <input type="text" readonly>
                                </label>
                            </form>
                            <div class="tombol d-flex gap-2">
                                <button class="btn btn-detail"><a href="#">Lihat Detail</a></button>
                                <button class="btn btn-qr"><a href="#">Qr-Absen</a></button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card2">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="fw-bold">Undangan Terbaru</h4>
                            <form action="">
                                <label for="">Judul:
                                    <input type="text" readonly>
                                </label>
                                <label for="">Waktu:
                                    <input type="text" readonly>
                                </label>
                                <label for="">Ruangan:
                                    <input type="text" readonly>
                                </label>
                            </form>
                            <div class="progress mt-4" role="progressbar" aria-label="" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 50%">Menunggu Konfirmasi</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </main> 
    </div> 
        <br><br><br>
        <?php include('footer.php'); ?>

    <script>
    /* KALENDER */
    function generateCalendar2026(month) {
        const calendarBody = document.getElementById('calendar-body');
        const firstDay = new Date(2026, month, 1).getDay();
        const daysInMonth = new Date(2026, month + 1, 0).getDate();

        let date = 1;
        let html = "";

        for (let i = 0; i < 6; i++) {
            html += "<tr>";
            for (let j = 0; j < 7; j++) {
                if (i === 0 && j < firstDay) {
                    html += "<td></td>";
                } else if (date > daysInMonth) {
                    html += "<td></td>";
                } else {
                    let event = "";

                    if (date === 28 && month === 0) { // 28 Januari
                        event = `<div class="spinner-grow spinner-grow-sm tag-yellow" role="status">
                                <span class="visually-hidden"></span>
                                </div>
                                <div class="event-tag">Rapat Evaluasi</div>`;
                    }
                    if (date === 12 && month === 0) { // 12 Januari
                        event = `<div class="spinner-grow spinner-grow-sm tag-success" role="status">
                                <span class="visually-hidden"></span>
                                </div>
                                <div class="event-tag">Rapat Sensus</div>`;
                    }

                    html += `<td>${date}${event}</td>`;
                    date++;
                }
            }
            html += "</tr>";
            if (date > daysInMonth) break;
        }
        calendarBody.innerHTML = html;
    }

    // Jalankan untuk Januari (0)
    generateCalendar2026(0);
</script>

</body>
</html>