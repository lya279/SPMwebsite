<?php
# Memulakan fungsi session
session_start();

# Memanggil fail header dan fail kawalan-admin.php
include('header.php');
include('kawalan-admin.php');
include('connection.php');

# Menyemak kewujudan data GET.
if(empty($_GET)) {
    die("<script>window.location.href='menu-senarai.php';</script>");
}
# Mendapatkan maklumat menu
$sql_menu       =   "select* from menu, kategori where 
                    menu.idkategori = kategori.idkategori
                    and menu.idmenu = '".$_GET['idmenu']."'";
$lak_menu       =   mysqli_query($condb,$sql_menu);
$m              =   mysqli_fetch_array($lak_menu);

# Mendapatkan data kategori
$sql_kat    =   "select* from kategori";
$lak_kat    =   mysqli_query($condb,$sql_kat);
?>

<h3 style="text-align: center; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #ff69b4; font-size: 24px; margin-top: 20px;">Kemaskini Menu Baru</h3>
<form enctype="multipart/form-data" method='POST'
action='menu-kemaskini-proses.php?idmenu=<?= $_GET['idmenu'] ?>' 
style="max-width: 500px; margin: 0 auto; padding: 20px; background-color: #fff0f5; border-radius: 10px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">

    <label for="namamenu" style="font-weight: bold; color: #ff69b4;">Nama Menu:</label><br>
    <input required type='text' name='namamenu' id="namamenu" value='<?= $m['namamenu'] ?>' style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ffb6c1; border-radius: 8px; font-size: 14px;"><br>

    <label for="keterangan" style="font-weight: bold; color: #ff69b4;">Keterangan:</label><br>
    <input required type='text' name='keterangan' id="keterangan" value='<?= $m['keterangan'] ?>' style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ffb6c1; border-radius: 8px; font-size: 14px;"><br>

    <label for="harga" style="font-weight: bold; color: #ff69b4;">Harga (RM):</label><br>
    <input required type='number' name='harga' step='0.01' id="harga" value='<?= $m['harga']?>' style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ffb6c1; border-radius: 8px; font-size: 14px;"><br>

    <label for="idkategori" style="font-weight: bold; color: #ff69b4;">Kategori:</label><br>
    <select name='idkategori' id="idkategori" style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ffb6c1; border-radius: 8px; font-size: 14px;">
        <option value='<?= $m['idkategori'] ?>'><?= $m['kategorimenu'] ?></option>
        <?php while($k = mysqli_fetch_array($lak_kat)):
               if($k['idkategori'] != $m['idkategori']): ?>
                      <option value ='<?= $k['idkategori'] ?>'>
                      <?= $k['kategorimenu'] ?>
                      </option>
        <?php endif; endwhile; ?>
    </select><br>

    <label for="gambar" style="font-weight: bold; color: #ff69b4;">Gambar:</label><br>
    <input type='file' name='gambar' id="gambar" style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ffb6c1; border-radius: 8px; font-size: 14px; background-color: white; cursor: pointer;"><br>

    <input type='submit' value='Kemaskini' style="width: 100%; padding: 12px; background-color: #ff69b4; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; transition: background-color 0.3s ease;" onmouseover="this.style.backgroundColor='#ff1493';" onmouseout="this.style.backgroundColor='#ff69b4';">
</form> 

<?php include ('footer.php'); ?>