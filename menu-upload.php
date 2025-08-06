<?php
# memulakan fungsi session & fail header
session_start();
include('header.php');
include('kawalan-admin.php');
?>

<!-- Tajuk Laman -->
<h3 style="text-align: center; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #ff69b4; 
font-size: 24px; margin-top: 20px;">Muat Naik Data Menu (*.txt)</h3>

<!-- Borang untuk muat naik fail -->
<form action="" method="POST" enctype="multipart/form-data" style="max-width: 500px; margin: 0 auto; padding: 20px;
 background-color: #fff0f5; border-radius: 10px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">

    <h3 style="text-align: center; font-family: Arial, sans-serif; color: #ff69b4; font-weight: bold; 
    margin-bottom: 20px;">Sila Pilih Fail .txt yang ingin diupload</h3>
    
    <label for="data" style="font-weight: bold; color: #ff69b4; display: block; margin-bottom: 10px;">Fail (.txt):</label>
    <input type="file" name="data" id="data" style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ffb6c1; 
    border-radius: 8px; font-size: 14px; background-color: white; cursor: pointer;">
    
    <button type="submit" name="upload" style="width: 100%; padding: 12px; background-color: #ff69b4; 
    color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; 
    transition: background-color 0.3s ease;" onmouseover="this.style.backgroundColor='#ff1493';" 
    onmouseout="this.style.backgroundColor='#ff69b4';">MUAT NAIK</button>

</form>

<?php
# Bahagian proses fail selepas tekan "MUAT NAIK"
if (isset($_POST['upload'])) {
    include('connection.php');

    $namafailsementara = $_FILES['data']['tmp_name'];
    $namafail = $_FILES['data']['name'];
    $jenisfail = $_FILES['data']['type'];
    $saizfail = $_FILES['data']['size'];

    if ($saizfail > 0 && $jenisfail == "text/plain") {
        $fail_data = fopen($namafailsementara, "r");
        $bil = 0;

        while (!feof($fail_data)) {
            $ambilbarisdata = fgets($fail_data);
            $data = explode("|", $ambilbarisdata);

            // Elak error bila baris tak lengkap
            if (count($data) < 5) {
                continue;
            }

            $idmenu     = trim($data[0]);
            $namamenu   = trim($data[1]);
            $idkategori = trim($data[2]);
            $keterangan = trim($data[3]);
            $harga      = trim($data[4]);

            // Semak ID menu jika sudah wujud
            $pilih = mysqli_query($condb, "SELECT * FROM menu WHERE idmenu = '$idmenu'");
            if (mysqli_num_rows($pilih) > 0) {
                echo "<script>alert('ID menu \"$idmenu\" telah wujud. Sila tukar ID dalam fail txt.');</script>";
                continue;
            }

            // Simpan ke dalam pangkalan data
            $sql_simpan = "INSERT INTO menu SET
                idmenu = '$idmenu',
                namamenu = '$namamenu',
                idkategori = '$idkategori',
                keterangan = '$keterangan',
                harga = '$harga'";

            $laksana = mysqli_query($condb, $sql_simpan);
            if ($laksana) {
                $bil++;
            }
        }

        fclose($fail_data);

        // Papar popup selepas fail ditutup
        if ($bil > 0) {
            echo "<script>
                alert('Import fail data selesai. Sebanyak $bil data telah disimpan.');
                window.location.href='menu-senarai.php';
            </script>";
        } else {
            echo "<script>
                alert('Tiada data dimasukkan. Sila semak kandungan fail.');
                window.location.href='menu-senarai.php';
            </script>";
        }

    } else {
        echo "<script>alert('Hanya fail .txt yang tidak kosong dibenarkan.');</script>";
    }
}

include('footer.php');
?>
