<?php
session_start();
include('header.php');
include('connection.php');

$tambahan = "";
if (!empty($_GET['jenis'])) {
    $tambahan = " WHERE idkategori='" . $_GET['jenis'] . "' ";
}
$sql = "SELECT * FROM menu $tambahan ORDER BY idkategori, namamenu ASC";
$laksana = mysqli_query($condb, $sql);

$sql_kategori = "SELECT * FROM kategori";
$laksana_kategori = mysqli_query($condb, $sql_kategori);
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Restoran Sushilicous - Menu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #ffeef8, #ffd6e0);
            color: #333;
        }

        .category-nav {
            text-align: center;
            margin: 30px auto;
        }
        .category-nav a {
            text-decoration: none;
            background: linear-gradient(135deg, #ff69b4, #ff1493);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            margin: 5px;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        .category-nav a:hover {
            background: linear-gradient(135deg, #f06292, #ec407a);
            transform: scale(1.05);
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
            gap: 25px;
            padding: 30px;
            max-width: 1200px;
            margin: auto;
        }

        .menu-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
        }

        .menu-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 30px rgba(0, 0, 0, 0.2);
        }

        .menu-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .menu-details {
            padding: 20px;
        }

        .menu-details h3 {
            margin-bottom: 10px;
            color: #e91e63;
        }

        .menu-details p {
            font-size: 14px;
            color: #666;
            margin-bottom: 8px;
        }

        .price {
            font-size: 16px;
            font-weight: bold;
            color: #d81b60;
        }

        .special-label {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
            color: white;
        }

        .kombo { background: #ff4081; }
        .minuman { background: #ec407a; }
        .makanan { background: #f06292; }

        .order-btn {
            display: inline-block;
            margin-top: 10px;
            background: linear-gradient(135deg, #ff80ab, #f50057);
            color: white;
            padding: 10px 15px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .order-btn:hover {
            background: linear-gradient(135deg, #f06292, #ec407a);
            transform: scale(1.05);
        }

        @media (max-width: 600px) {
            .menu-details h3 { font-size: 16px; }
            .menu-details p { font-size: 13px; }
        }
    </style>
</head>
<body>

<!-- Navigasi Kategori -->
<div class="category-nav">
    <a href="menu.php">SEMUA</a>
    <?php while ($mm = mysqli_fetch_array($laksana_kategori)) { ?>
        <a href="menu.php?jenis=<?= $mm['idkategori'] ?>"><?= $mm['kategorimenu'] ?></a>
    <?php } ?>
</div>

<!-- Senarai Menu -->
<div class="menu-grid">
    <?php
    if (mysqli_num_rows($laksana) != 0) {
        while ($m = mysqli_fetch_array($laksana)) {
            $is_kombo = ($m['idkategori'] == 'CM');
            $is_minuman = ($m['idkategori'] == 'MN');
            $is_makanan = ($m['idkategori'] == 'MK');
            ?>
            <div class="menu-card">
                <img src="gambar/<?= $m['gambar'] ?>" alt="<?= htmlspecialchars($m['namamenu']) ?>">
                <div class="menu-details">
                    <h3><?= htmlspecialchars($m['namamenu']) ?></h3>
                    <p><?= htmlspecialchars($m['keterangan']) ?></p>
                    <span class="price">RM <?= number_format($m['harga'], 2) ?></span><br>
                    <?php if ($is_kombo): ?>
                        <span class="special-label kombo">[KOMBO]</span>
                    <?php elseif ($is_minuman): ?>
                        <span class="special-label minuman">[MINUMAN]</span>
                    <?php elseif ($is_makanan): ?>
                        <span class="special-label makanan">[MAKANAN]</span>
                    <?php endif; ?>
                    <br>
                    <a href="tempah-tambah.php?page=menu&jenis=<?= $m['idkategori'] ?>&idmenu=<?= $m['idmenu'] ?>" class="order-btn">
                        <i class="fa fa-cart-plus"></i> TEMPAH SEKARANG
                    </a>
                </div>
            </div>
        <?php }
    } else {
        echo "<p style='text-align:center; color:#d81b60;'>Menu kategori ini belum didaftarkan.<br>Sila daftar menu terlebih dahulu.</p>";
    }
    ?>
</div>
</body>
</html>
