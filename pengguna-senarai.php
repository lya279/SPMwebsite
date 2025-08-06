<?php
session_start();
include('header.php');
include('connection.php');
include('kawalan-admin.php');
?>

<h3 align="center" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
color: #e91e63; font-size: 28px; margin-top: 20px; 
text-shadow: 2px 2px 4px rgba(233, 30, 99, 0.2);">Senarai Pengguna</h3>

<div style="max-width: 1200px; margin: 0 auto; padding: 20px; background-color: #ffe4ec; 
border-radius: 12px; box-shadow: 0 6px 12px rgba(233, 30, 99, 0.2); overflow-x: auto;">
    <form action="" method="POST" style="display: flex; justify-content: center; margin-bottom: 20px;">
        <input type="text" name="nama" placeholder="Carian Nama Pengguna" style="padding: 10px; 
        border: 1px solid #f48fb1; border-radius: 4px; width: 200px; margin-right: 10px;">
        <input type="submit" value="CARI" style="padding: 10px 15px; background: #e91e63; color: white; 
        border: none; border-radius: 4px; cursor: pointer;">
    </form>

    <div style="display: flex; justify-content: space-between; flex-wrap: wrap; align-items: center; margin-bottom: 15px;">
        <div style="display: flex; gap: 10px;">
            <a href="pengguna-upload.php" class="btn-pink">MUAT NAIK DATA PENGGUNA</a>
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
                <th>Nama</th>
                <th>No. Telefon</th>
                <th>Kata Laluan</th>
                <th>Tahap</th>
                <th>Tindakan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $tambahan = "";
            if (!empty($_POST['nama'])) {
                $nama = mysqli_real_escape_string($condb, $_POST['nama']);
                $tambahan = " WHERE pengguna.nama LIKE '%" . $nama . "%'";
            }

            $arahan_papar = "SELECT * FROM pengguna $tambahan";
            $laksana = mysqli_query($condb, $arahan_papar);

            while ($m = mysqli_fetch_array($laksana)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($m['nama']) . "</td>";
                echo "<td>" . htmlspecialchars($m['notel']) . "</td>";
                echo "<td>" . htmlspecialchars($m['password']) . "</td>";
                echo "<td>" . htmlspecialchars($m['tahap']) . "</td>";
                echo "<td>
                        <a href='pengguna-kemaskini-borang.php?notel=" . htmlspecialchars($m['notel']) . "' class='btn-mini'>Kemaskini</a>
                        <a href='pengguna-padam-proses.php?notel=" . htmlspecialchars($m['notel']) . "' onclick=\"return confirm('Anda pasti anda ingin memadam data ini?');\" class='btn-mini btn-delete'>Padam</a>
                      </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include('footer.php'); ?>

<!-- Gaya CSS -->
<style>
.pink-table {
    width: 100%;
    border-collapse: collapse;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 12px rgba(233, 30, 99, 0.2);
}

.pink-table th, .pink-table td {
    padding: 14px;
    text-align: center;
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
}

.btn-circle:hover {
    background: #ec407a;
}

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

<!-- JavaScript -->
<script>
function ubahSaizTulisan(change) {
    const table = document.getElementById('saiz');
    if (!table) return;

    const elements = table.querySelectorAll('td, th');
    elements.forEach(el => {
        const currentSize = parseFloat(window.getComputedStyle(el).fontSize);
        const newSize = currentSize + change;

        if (newSize >= 10 && newSize <= 24) {
            el.style.fontSize = newSize + 'px';
        }
    });
}

function resetSaizTulisan() {
    const table = document.getElementById('saiz');
    if (!table) return;

    const elements = table.querySelectorAll('td, th');
    elements.forEach(el => {
        el.style.fontSize = '16px'; // Tetapan saiz asal
    });
}

function CETAKHalaman() {
    window.print();
}
</script>

