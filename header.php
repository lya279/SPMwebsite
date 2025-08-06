<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restoran Sushilicous</title>
    <link rel="stylesheet" href="w3.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Allerta+Stencil">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bungee&display=swap" rel="stylesheet">
    <style>
        /* Font utama untuk tajuk */
        .w3-allerta {
            font-family: "Bungee", Sans-serif;
            font-size: 3rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            background: linear-gradient(45deg, #ff69b4, #ff1493, #ff69b4);
            -webkit-background-clip: text;
            color: transparent;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
            animation: glow 2s infinite alternate, blink 1.5s infinite; /* Animasi gabungan */
            transition: transform 0.5s ease, filter 0.5s ease;
        }
        /* Animasi cahaya pada tajuk */
        @keyframes glow {
            from {
                text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
            }
            to {
                text-shadow: 4px 4px 12px rgba(255, 105, 180, 0.8), 0 0 20px rgba(255, 20, 147, 0.6);
            }
        }
        /* Animasi kelip-kelip */
        @keyframes blink {
            0%, 50% {
                opacity: 1; /* Tajuk terlihat penuh */
            }
            51%, 100% {
                opacity: 0; /* Tajuk menghilang sejenak */
            }
        }
        /* Hover effect pada tajuk */
        .w3-allerta:hover {
            transform: scale(1.1) skewX(-5deg); /* Efek 3D miring */
            filter: brightness(1.2); /* Meningkatkan kecerahan */
        }
        /* Pink pastel background for logged-in users */
        body.logged-in {
            background-color: #FFDDEE;
        }
        /* Tajuk dengan latar belakang pink pastel */
        .w3-container.w3-teal {
            background-color: #FFDDEE !important;
            position: relative;
            overflow: hidden;
        }
        /* Efek partikel di latar belakang */
        .w3-container.w3-teal::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 105, 180, 0.2) 10%, transparent 10.01%),
                        radial-gradient(circle, rgba(255, 105, 180, 0.3) 10%, transparent 10.01%);
            background-size: 50px 50px;
            animation: moveParticles 10s linear infinite;
            z-index: -1;
        }
        /* Animasi pergerakan partikel */
        @keyframes moveParticles {
            0% {
                transform: translate(0, 0);
            }
            100% {
                transform: translate(-50%, -50%);
            }
        }
        /* Menu bar styling */
        .w3-bar {
            background: linear-gradient(to right, #ff69b4, #ff1493);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        /* Font untuk menu navigasi */
        .w3-bar-item {
            font-family: "Roboto", Sans-serif;
            font-weight: 700;
            font-size: 1.1rem;
            color: #fff;
            padding: 12px 20px;
            transition: all 0.3s ease;
            border-radius: 20px;
            margin: 0 5px;
        }
        /* Efek hover pada menu navigasi */
        .w3-bar-item:hover {
            background: #fff;
            color: #ff1493;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        /* Dropdown button styling */
        .w3-dropdown-hover .w3-button {
            background: #ff69b4;
            color: #fff;
            border-radius: 20px;
            padding: 10px 20px;
            transition: all 0.3s ease;
            position: relative;
        }
        /* Efek hover pada tombol dropdown */
        .w3-dropdown-hover .w3-button:hover {
            background: #ff1493;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        /* Dropdown content styling */
        .w3-dropdown-content {
            background: linear-gradient(to bottom, #fff, #ffe6f2);
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px) rotateX(-10deg);
            transform-origin: top;
            transition: all 0.4s ease;
        }
        /* Dropdown content visible on hover */
        .w3-dropdown-hover:hover .w3-dropdown-content {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) rotateX(0deg);
        }
        /* Dropdown links styling */
        .w3-dropdown-content a {
            font-family: "Roboto", Sans-serif;
            font-size: 1rem;
            color: #333;
            padding: 12px 20px;
            display: block;
            transition: all 0.3s ease;
            border-bottom: 1px solid #f0f0f0;
            position: relative;
        }
        /* Remove bottom border for last link */
        .w3-dropdown-content a:last-child {
            border-bottom: none;
        }
        /* Efek hover pada dropdown links */
        .w3-dropdown-content a:hover {
            background: linear-gradient(to right, #ffefff, #fff0f5);
            color: #ff1493;
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        /* Tombol logout styling */
        .logout-button {
            background: #ff1493;
            color: #fff;
            border-radius: 20px;
            padding: 10px 20px;
            transition: all 0.3s ease;
        }
        /* Efek hover pada tombol logout */
        .logout-button:hover {
            background: #fff;
            color: #ff1493;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        /* Styling untuk ikon */
        .icon {
            margin-right: 8px;
            font-size: 1.2rem;
            vertical-align: middle;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body class="<?php echo isset($_SESSION['tahap']) ? 'logged-in' : ''; ?>">
<!-- tajuk -->
<div class="w3-container w3-teal w3-center">
    <h1 class='w3-allerta'>
        <b>Restoran Sushilicous</b>
    </h1>
</div>
<!-- menu -->
<div class="w3-bar">
    <?php
    # Untuk memaparkan bilangan pada cart
    if (isset($_SESSION['orders'])) {
        $bil = "<span style='color:#fff;'>[" . count($_SESSION['orders']) . "]</span>";
    } else {
        $bil = "";
    }
    ?>
    <?php if (!empty($_SESSION['tahap'])) { ?>
        <!-- Menu admin : dipaparkan sekiranya admin telah login -->
        <?php if ($_SESSION['tahap'] == "ADMIN") { ?>
            <a class='w3-bar-item w3-button' href='menu.php'>
                <i class="fa fa-cutlery icon"></i>Menu
            </a>
            <div class='w3-dropdown-hover'>
                <button class="w3-button">
                    <i class="fa fa-shopping-cart icon"></i>Tempah
                </button>
                <div class='w3-dropdown-content w3-bar-block w3-card-4'>
                    <a class='w3-bar-item w3-button' href='tempah-cart.php'>
                        <i class="fa fa-cart-plus icon"></i>Cart<?= $bil ?>
                    </a>
                    <a class='w3-bar-item w3-button' href='tempah-sejarah.php'>
                        <i class="fa fa-history icon"></i>Sejarah Tempahan
                    </a>
                </div>
            </div>
            <div class='w3-dropdown-hover'>
                <button class="w3-button">
                    <i class="fa fa-list-alt icon"></i><b>Senarai</b>
                </button>
                <div class='w3-dropdown-content w3-bar-block w3-card-4'>
                    <a class='w3-bar-item w3-button' href='pengguna-senarai.php'>
                        <i class="fa fa-users icon"></i>Senarai Pengguna
                    </a>
                    <a class='w3-bar-item w3-button' href='menu-senarai.php'>
                        <i class="fa fa-bars icon"></i>Senarai menu
                    </a>
                </div>
            </div>
            <a class='w3-bar-item w3-button' href='laporan.php'>
                <i class="fa fa-file-text-o icon"></i>Laporan Tempahan
            </a>
            <a class='w3-bar-item w3-button logout-button' href='logout.php'>
                <i class="fa fa-sign-out icon"></i>Logout
            </a>
        <?php } elseif ($_SESSION['tahap'] == "PEMBELI") { ?>
            <!-- Menu pembeli : dipaparkan sekiranya pembeli telah login -->
            <a class='w3-bar-item w3-button' href='menu.php'>
                <i class="fa fa-cutlery icon"></i>Menu
            </a>
            <div class='w3-dropdown-hover'>
                <button class="w3-button">
                    <i class="fa fa-shopping-cart icon"></i><b>Tempah</b>
                </button>
                <div class='w3-dropdown-content w3-bar-block w3-card-4'>
                    <a class='w3-bar-item w3-button' href='tempah-cart.php'>
                        <i class="fa fa-cart-plus icon"></i>Cart<?= $bil ?>
                    </a>
                    <a class='w3-bar-item w3-button' href='tempah-sejarah.php'>
                        <i class="fa fa-history icon"></i>Sejarah Tempahan
                    </a>
                </div>
            </div>
            <a class='w3-bar-item w3-button logout-button' href='logout.php'>
                <i class="fa fa-sign-out icon"></i>Logout
            </a>
        <?php } ?>
    <?php } else { ?>
        <!-- menu Laman Utama : dipaparkan sekiranya admin atau pembeli tidak login -->
        <a class='w3-bar-item w3-button' href='index.php'>
            <i class="fa fa-home icon"></i>Laman Utama
        </a>
        <a class='w3-bar-item w3-button' href='login.php'>
            <i class="fa fa-sign-in icon"></i>Log Masuk
        </a>
        <a class='w3-bar-item w3-button' href='signup.php'>
            <i class="fa fa-user-plus icon"></i>Daftar Pengguna
        </a>
    <?php } ?>
</div>
<!-- isikandungan -->
<div class='w3-container'>
    <!-- Content goes here -->
</div>
</body>
</html>