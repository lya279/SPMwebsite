<?php
# Memulakan fungsi session dan memanggil fail header.php
session_start();
include('header.php');
# Memanggil fail connection
include('connection.php');

$sql_kat    =   "select* from  kategori";
$lak_kat    =   mysqli_query($condb,$sql_kat);
?>

<!-- Bahagian Borang(form) Login -->
<h3 style="text-align: center; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #ff69b4; font-size: 24px; margin-top: 20px;">Pendaftaran Menu Baru</h3>
<p style="text-align: center; font-family: Arial, sans-serif; color: #555; font-size: 16px;">Sila Lengkapkan Maklumat di bawah</p>
<form action='' method='POST' enctype='multipart/form-data' style="max-width: 500px; margin: 0 auto; padding: 20px; background-color: #fff0f5; border-radius: 10px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
    <label for="idmenu" style="font-weight: bold; color: #ff69b4;">ID Menu:</label><br>
    <input required type='text' name='idmenu' id="idmenu" style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ffb6c1; border-radius: 8px; font-size: 14px;"><br>

    <label for="namamenu" style="font-weight: bold; color: #ff69b4;">Nama Menu:</label><br>
    <input required type='text' name='namamenu' id="namamenu" style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ffb6c1; border-radius: 8px; font-size: 14px;"><br>

    <label for="keterangan" style="font-weight: bold; color: #ff69b4;">Keterangan:</label><br>
    <input required type='text' name='keterangan' id="keterangan" style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ffb6c1; border-radius: 8px; font-size: 14px;"><br>

    <label for="harga" style="font-weight: bold; color: #ff69b4;">Harga (RM):</label><br>
    <input required type='number' name='harga' step='0.01' id="harga" style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ffb6c1; border-radius: 8px; font-size: 14px;"><br>

    <label for="idkategori" style="font-weight: bold; color: #ff69b4;">Kategori:</label><br>
    <select name='idkategori' id="idkategori" style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ffb6c1; border-radius: 8px; font-size: 14px;">
        <?php while($k = mysqli_fetch_array($lak_kat)): ?>
            <option value='<?= $k['idkategori'] ?>'><?= $k['kategorimenu'] ?></option>
        <?php endwhile; ?>
    </select><br>

    <label for="gambar" style="font-weight: bold; color: #ff69b4;">Gambar:</label><br>
    <input required type='file' name='gambar' id="gambar" style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ffb6c1; border-radius: 8px; font-size: 14px; background-color: white; cursor: pointer;"><br>

    <input type='submit' value='SIMPAN' style="width: 100%; padding: 12px; background-color: #ff69b4; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; transition: background-color 0.3s ease;" onmouseover="this.style.backgroundColor='#ff1493';" onmouseout="this.style.backgroundColor='#ff69b4';">
</form>

<?php
# Menyemak kewujudan data POST
if(!empty($_POST)){

    # Mengambil data daripada borang (form)
    $idmenu        =   $_POST['idmenu'];
    $namamenu      =   $_POST['namamenu'];
    $keterangan     =   $_POST['keterangan'];
    $idkategori    =   $_POST['idkategori'];
    $harga          =   $_POST['harga'];

    # Mengambil data gambar 
    $timestmp           =    date('Y-m-d-His');
    $nama_fail          =    basename($_FILES['gambar']['name']);
    $format_gambar      =    pathinfo($nama_fail,PATHINFO_EXTENSION);
    $lokasi             =    $_FILES['gambar']['tmp_name'];
    $nama_baru          =    $timestmp.".".$format_gambar;

    # Data validation : had atas 
    if(!is_numeric($harga) and $harga > 0){
        die("<script>
                alert('Ralat Harga');
                location.href='daftar-menu.php';
            </script>" );
    }
    # Semak idmenu dah wujud atau belum
    $sql_semak  =   "select idmenu from menu where idmenu = '$idmenu' ";
    $laksana_semak  =    mysqli_query($condb,$sql_semak);
    if(mysqli_num_rows($laksana_semak)==1){
        die("<script>
                alert('idmenu telah digunakan. Sila guna idmenu yang lain');
                location.href='menu-daftar.php';
            </script>" );
    }

    # proses menyimpan data
    $sql_simpan =    "insert into menu set
                         idmenu     = '$idmenu',
                         namamenu   = '$namamenu',
                         idkategori = '$idkategori',
                         keterangan  = '$keterangan',
                         harga       = '$harga',
                         gambar      = '$nama_baru'
                     ";
    $laksana    =    mysqli_query($condb,$sql_simpan);

    # Pengujian proses menyimpan data
    if($laksana){
        #jika berjaya
        echo " <script>
               alert('Import fail data selesai. Sebanyak $bil data telah disimpan');
               location.href='menu-senarai.php';
               </script>";

        # MUAT NAIK gambar 
        move_uploaded_file($lokasi,"gambar/".$nama_baru);

    }else{
        #jika gagal papar punca error
        echo "<p style='color:red;'>Pendaftaran Gagal</p>";
        echo $sql_simpan.mysqli_error($condb);
    }
}
?>
<?php include('footer.php'); ?>