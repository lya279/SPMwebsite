<?php
# Memulakan fungsi session
session_start();

include('header.php');
include('connection.php');
$jumlah_harga = 0;

# Mendapatkan data tempahan 
$sql_pilih = "SELECT * FROM tempahan, menu, resit
WHERE
     tempahan.noresit   = resit.noresit
AND  tempahan.idmenu    = menu.idmenu
AND  tempahan.noresit   = '".$_GET['noresit']."' ";
$laksana = mysqli_query($condb,$sql_pilih);
?>

<!-- Memaparkan data tempahan pada resit -->
<h3 style="text-align: center; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #e91e63; font-size: 28px; margin-bottom: 20px; text-shadow: 2px 2px 4px rgba(233, 30, 99, 0.2);">Resit Tempahan</h3>

<div style="max-width: 800px; margin: 0 auto; padding: 20px; background-color: #ffe4ec; border-radius: 12px; box-shadow: 0 6px 12px rgba(233, 30, 99, 0.2);">
    
    <!-- Butang Ubah Saiz & CETAK -->
    <div style="display: flex; justify-content: flex-end; align-items: center; gap: 10px; margin-bottom: 15px;">
        <span style="font-weight: bold;">Ubah saiz tulisan:</span>
        <button onclick="ubahSaizTulisan(-2)" class="btn-circle">-</button>
        <button onclick="ubahSaizTulisan(2)" class="btn-circle">+</button>
        <button onclick="resetSaizTulisan()" class="btn-circle">Reset</button>
        <button onclick="CETAKHalaman()" class="btn-pink">CETAK</button>
    </div>

    <table id='saiz' align='center' border='1' width='100%' style="border-collapse: collapse; font-family: Arial, sans-serif; font-size: 14px; background-color: #ffffff; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
        <tr align='center' style="background-color: #ff69b4; color: white; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">
            <td>Menu</td>
            <td>Kuantiti</td>
            <td>Harga<br>Seunit (RM)</td>
            <td>Jumlah Harga (RM)</td>
        </tr>

        <?php while($m=mysqli_fetch_array($laksana)){ ?>
        <tr style="background-color: #ffffff; transition: background-color 0.3s ease;" onmouseover="this.style.backgroundColor='#fff0f5';" onmouseout="this.style.backgroundColor='#ffffff';">
            <td style="padding: 12px; border-bottom: 1px solid #ffb6c1;"><?= $m['namamenu'] ?></td>
            <td align='center' style="padding: 12px; border-bottom: 1px solid #ffb6c1;"><?= $m['kuantiti'] ?></td>
            <td align='right' style="padding: 12px; border-bottom: 1px solid #ffb6c1;"><?= number_format($m['hargaasal'], 2) ?></td>
            <td align='right' style="padding: 12px; border-bottom: 1px solid #ffb6c1;"><?php
                $harga = $m['kuantiti'] * $m['hargaasal'];
                $jumlah_harga = $jumlah_harga + $harga;
                echo number_format($harga, 2);
            ?></td>
        </tr>
        <?php } ?>
        <tr align='right' style="background-color: #ff69b4; color: white; font-weight: bold;">
            <td colspan='3' style="padding: 12px;">Jumlah Bayaran (RM)</td>
            <td style="padding: 12px;"><?= number_format($jumlah_harga, 2) ?></td>
        </tr>
    </table>
</div>

<?php include('footer.php'); ?>

<style>
/* Buttons Styling */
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

/* Print Styling */
@media print {
    * {
        background: white !important;
        color: black !important;
    }

    .btn-pink, .btn-circle {
        display: none !important;
    }
}
</style>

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
        el.style.fontSize = '14px';
    });
}

function CETAKHalaman() {
    window.print();
}
</script>
