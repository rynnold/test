    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #1e2d3b;
            --primary-dark: #243b61;
            --accent: #4f6ef7;
            --bg: #f4f6fb;
            --text: #1f2937;
        }

        * {
            box-sizing: border-box
        }
        .poppins-semibold {
            font-family: "Poppins", sans-serif;
            font-weight: 600;
            font-style: normal;
        }

        .wrapper {
            display: flex;
            align-items: stretch;
            min-height: 50%;
        }

        /* sidebar */
        .sidebar {
            background: linear-gradient(180deg, #0f2027, #203a43, #2c5364);
            color: #fff;
            min-height: 150%;
            padding: 24px;
        }


        /* UNTUK BAGIAN BRAND*/
        .brand {
            text-align: center;
            margin-bottom: 30px;
            cursor: pointer;
        }

        .logo {
            margin-top: -20px;
            width: 120px;
            transition: all 0.4s ease;
        }

        .brand:hover .logo {
            transform: scale(1.2);
            filter: drop-shadow(0 12px 25px rgba(255, 255, 255, 0.35));
        }

        .brand-name {
            margin-bottom: -12px;
            margin-top: 3px;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 1px;
            position: relative;
            white-space: nowrap;
            overflow: hidden;
        }

        .brand-name span {
            color: #7dd3fc;
        }

        .brand-name::after {
            content: "";
            position: absolute;
            bottom: -6px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 3px;
            transition: width 0.4s ease;
        }

        .brand:hover .brand-name::after {
            width: 70%;
        }

        .profile {
            background: rgba(255, 255, 255, 0.15);
            border: none;
            padding: 5px 10px;
            margin-bottom: 30px;
            border-radius: 25px;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: 0.3s;

            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
        }

        .profile select {
            width: 120%;
            background: transparent !important;
            color: #fff;
            border: none;
            outline: none;
        }

        .profile:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        /* BAGIAN MENU*/
        .menu {
            list-style: none;
            padding: 0;
            margin: 0;
            position: relative;
        }

        .menu li {
            position: relative;
            margin-top: 10px;
        }

        .menu a {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 12px 14px;
            text-decoration: none;
            color: rgba(255, 255, 255, .85);
            border-radius: 10px;
            position: relative;
            transition: all 0.3s ease;
            z-index: 2;
        }

        .menu a:hover {
            background: rgba(255, 255, 255, .12);
            color: #fff;
        }

        /* underline animation */
        .menu .underline {
            position: absolute;
            left: 14px;
            bottom: 0;
            height: 3px;
            width: 0;
            background: #fff;
            border-radius: 3px;
            transition: .35s cubic-bezier(.4, 0, 0.30, 1);
        }

        .menu a {
            position: relative;
            overflow: hidden;
        }


        .menu a::before {
            content: "";
            position: absolute;
            inset: 0;
            background: #fff;
            border-radius: 10px;

            /* AWAL TIDAK KELIHATAN */
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .45s cubic-bezier(.4, 0, .2, 1);
            z-index: -1;
        }

        .menu a.active::before {
            transform: scaleX(1);
        }

        /* HOVER PREVIEW */
        .menu a:hover::before {
            transform: scaleX(1);
        }

        /* WARNA TEKS SAAT PUTIH */
        .menu a.active,
        .menu a:hover {
            color: var(--primary);
            font-weight: 600;
        }

        .menu a.active+.underline {
            width: calc(10% - 100%);
        }

        .menu li {
            animation: slideIn .5s ease both;
        }

        .menu li:nth-child(1) {
            animation-delay: .1s;
        }

        .menu li:nth-child(2) {
            animation-delay: .2s;
        }

        .menu li:nth-child(3) {
            animation-delay: .3s;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-12px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
    </style>

    <div class="wrapper">
        <aside class="sidebar">
            <div class="brand">
                <img src="assets/img/logo.png" alt="Logo SIMA HABATA" class="logo">
                <div class="brand-name">SIMA <span>HABATA</span></div>
            </div>
            <div class="profile">
                <select class="form-select form-select-sm">
                    <option selected style="color: #0f2027;">hadaina@gmail.com</option>
                    <option value="1" style="color: #0f2027;">Logout</option>
                </select>


            </div>

            <ul class="menu">
                <?php $current_page = basename($_SERVER['PHP_SELF']); ?>

                <li>
                    <a href="index.php" class="<?= ($current_page == 'index.php') ? 'active' : ''; ?>">
                        <i class="bi bi-calendar"></i> Lihat Jadwal
                    </a>
                    <div class="underline"></div>
                </li>

                <li>
                    <a href="buat_rapat.php" class="<?= ($current_page == 'buat_rapat.php') ? 'active' : ''; ?>">
                        <i class="bi bi-plus-circle"></i> Buat Rapat
                    </a>
                    <div class="underline"></div>
                </li>
                <li>
                    <a href="arsip-rapat.php" class="<?= ($current_page == 'arsip-rapat.php') ? 'active' : ''; ?>">
                        <i class="bi bi-clock-history"></i> arsip rapat
                    </a>
                    <div class="underline"></div>
                </li>

            </ul>
        </aside>

    </div>

    <script>
        const menuLinks = document.querySelectorAll('.menu a');

        menuLinks.forEach(link => {
            link.addEventListener('click', e => {

                menuLinks.forEach(l => {
                    l.classList.remove('active');
                    l.nextElementSibling.style.width = '0';
                });
                link.classList.add('active');
                link.nextElementSibling.style.width = 'calc(100% - 28px)';
            });
        });
    </script>