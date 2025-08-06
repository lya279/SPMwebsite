<?php
session_start();
include('header.php');
include('connection.php');
include('kawalan-admin.php');

$tambahan = "";
if (!empty($_POST['namamenu'])) {
    $tambahan = " and menu.namamenu like '%" . $_POST['namamenu'] . "%'";
}

$arahan_papar = "select * from menu, kategori 
where menu.idkategori = kategori.idkategori 
$tambahan order by menu.idkategori, menu.namamenu";

$laksana = mysqli_query($condb, $arahan_papar);
?>

<h3 align='center' style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #e91e63; font-size: 28px; 
margin-top: 20px; text-shadow: 2px 2px 4px rgba(233, 30, 99, 0.2);">Senarai Menu</h3>

<div style="max-width: 1200px; margin: 0 auto; padding: 20px; background-color: #ffe4ec; border-radius: 12px; 
box-shadow: 0 6px 12px rgba(233, 30, 99, 0.2); overflow-x: auto;">
    <form action='' method='POST' style="display: flex; justify-content: center; margin-bottom: 20px;">
        <input type='text' name='namamenu' placeholder='Carian Menu' style="padding: 10px; 
        border: 1px solid #f48fb1; border-radius: 4px; width: 200px; margin-right: 10px;">
        <input type='submit' value='CARI' style="padding: 10px 15px; background: #e91e63;
        color: white; border: none; border-radius: 4px; cursor: pointer;">
    </form>

    <div style="display: flex; justify-content: space-between; flex-wrap: wrap; align-items: center; margin-bottom: 15px;">
        <div style="display: flex; gap: 10px;">
            <a href='menu-daftar.php' class="btn-pink">DAFTAR MENU BARU</a>
            <a href='menu-upload.php' class="btn-pink">UPLOAD MENU BARU</a>
        </div>
        <div style="display: flex; align-items: center; gap: 10px;">
            <span style="font-weight: bold;">Ubah saiz tulisan:</span>
            <button onclick="ubahSaizTulisan(-2)" class="btn-circle">-</button>
            <button onclick="ubahSaizTulisan(2)" class="btn-circle">+</button>
            <button onclick="resetSaizTulisan()" class="btn-circle">Reset</button>
            <button onclick="CETAKHalaman()" class="btn-pink">CETAK</button>
        </div>
    </div>

    <table class="pink-table" id="saiz">
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Menu</th>
                <th>Harga (RM)</th>
                <th>Kategori</th>
                <th>Tindakan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($m = mysqli_fetch_array($laksana)) {
                echo "<tr>";
                echo "<td><img src='gambar/" . $m['gambar'] . "' width='100' style='border-radius: 8px; box-shadow: 0 4px 6px rgba(233, 30, 99, 0.2);'></td>";
                echo "<td>" . $m['namamenu'] . "<br><small style='color: #999;'>" . $m['keterangan'] . "</small></td>";
                echo "<td>" . number_format($m['harga'], 2) . "</td>";
                echo "<td>" . $m['kategorimenu'] . "</td>";
                echo "<td>
                        <a href='menu-kemaskini-borang.php?idmenu=" . $m['idmenu'] . "' class='btn-mini'>Kemaskini</a>
                        <a href='menu-padam-proses.php?idmenu=" . $m['idmenu'] . "' onclick=\"return confirm('Anda pasti anda ingin memadam data ini.')\" class='btn-mini btn-delete'>Padam</a>
                      </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include('footer.php'); ?>

<style>
/* Table Styling */
.pink-table {
    width: 100%;
    border-collapse: collapse;
    font-family: 'Segoe UI', Tahoma, sans-serif;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 12px rgba(233, 30, 99, 0.2);
}

.pink-table th, .pink-table td {
    padding: 14px;
    text-align: center;
    font-size: 16px; /* default size */
}

.pink-table thead {
    background: #f8bbd0;
    color: #880e4f;
}

.pink-table tbody tr {
    background-color: #fff0f5;
    transition: background-color 0.3s, transform 0.2s;
}

.pink-table tbody tr:hover {
    background-color: #fce4ec;
    transform: scale(1.01);
}

/* Buttons */
.btn-pink {
    padding: 10px 15px;
    background: #f06292;
    border: none;
    border-radius: 20px;
    font-weight: bold;
    text-decoration: none;
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-pink:hover {
    background: #ec407a;
    transform: scale(1.05);
}

.btn-mini {
    background: #f48fb1;
    color: white;
    padding: 6px 10px;
    border-radius: 10px;
    font-size: 0.9em;
    text-decoration: none;
    transition: background 0.3s ease;
}

.btn-mini:hover {
    background: #f06292;
}

.btn-delete {
    background: #e91e63;
}

.btn-delete:hover {
    background: #c2185b;
}

.btn-circle {
    background: #f06292;
    color: white;
    padding: 6px 10px;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    transition: background 0.3s ease;
    font-weight: bold;
}

.btn-circle:hover {
    background: #ec407a;
}

/* Print Styling */
@media print {
    * {
        background: white !important;
        color: black !important;
    }

    .btn-pink, .btn-mini, .btn-circle, form, a, button {
        display: none !important;
    }

    .pink-table {
        box-shadow: none;
    }

    .pink-table thead {
        background: #ddd !important;
        color: black !important;
    }
}
</style>

<script>
let defaultFontSize = 16;

function ubahSaizTulisan(change) {
    const table = document.getElementById('saiz');
    const cells = table.getElementsByTagName('td');
    for (let i = 0; i < cells.length; i++) {
        let currentSize = parseFloat(window.getComputedStyle(cells[i]).fontSize);
        cells[i].style.fontSize = (currentSize + change) + 'px';
    }
}

function resetSaizTulisan() {
    const table = document.getElementById('saiz');
    const cells = table.getElementsByTagName('td');
    for (let i = 0; i < cells.length; i++) {
        cells[i].style.fontSize = defaultFontSize + 'px';
    

    }
}

function CETAKHalaman() {
    window.print();
}
</script>
