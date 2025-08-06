<?php
# Memulakan fungsi session dan memanggil fail header.php
session_start();
include('header.php');
include('connection.php');
$jumlah_harga = 0 ;

# menyemak jika tatasusunan order kosong
if(!isset($_SESSION['orders']) or count($_SESSION['orders'])==0){
    die("<script>
    alert('Cart anda kosong');
    window.location.href='menu.php';
</script>");
} else {

# dapatkan bilangan setiap elemen
$bilangan = array_count_values($_SESSION['orders']);

# Filter elemen yang muncul lebih dari satu kali
$sama = array_filter($bilangan, function($count) {
    return $count >= 1;
});
# Memaparkan menu yang ditempah
echo "<table align='center' border='1' width='50%' style='border-collapse: collapse; font-family: Arial, sans-serif; font-size: 14px; margin-top: 20px; background-color: #fff0f5; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);'>
      <tr align='center' style='background-color: #ff69b4; color: white; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;'>
       <td>Menu</td>
       <td>Kuantiti</td>
       <td>Harga<br>Seunit (RM)</td>
       <td>Jumlah Harga (RM)</td>
    </tr>";

    foreach($sama as $key => $bil) {
        $sql = "select* from menu where idmenu = '$key'";
        $lak = mysqli_query($condb,$sql);
        $m=mysqli_fetch_array($lak);
?>
    <tr style="background-color: #ffffff; transition: background-color 0.3s ease;" onmouseover="this.style.backgroundColor='#fff0f5';" onmouseout="this.style.backgroundColor='#ffffff';">
        <td style="padding: 12px; border-bottom: 1px solid #ffb6c1;"><?= $m['namamenu'] ?></td>
        <td align='center' style="padding: 12px; border-bottom: 1px solid #ffb6c1;">
            <!-- butang menambah bilangan menu -->
            <a href = 'tempah-tambah.php?page=cart&idmenu=<?= $m['idmenu'] ?>' style="text-decoration: none; color: #ff69b4; font-weight: bold;">[ + ]</a>

            <?= $bil ?>

            <!-- butang membuang bilangan menu -->
            <a href = 'tempah-padam.php?idmenu=<?= $m['idmenu'] ?>' style="text-decoration: none; color: #ff1493; font-weight: bold;">[ - ]</a>

        </td>
        <td align='right' style="padding: 12px; border-bottom: 1px solid #ffb6c1;"><?= number_format($m['harga'], 2) ?></td>
        <td align='right' style="padding: 12px; border-bottom: 1px solid #ffb6c1;"><?php
        $harga = $bil*$m['harga'];
        $jumlah_harga = $jumlah_harga + $harga;
        echo number_format($harga,2) ?></td>
    </tr>
<?php   }
# memaparkan jenis tempahan 
echo "<tr align='right' style='background-color: #ff69b4; color: white; font-weight: bold;'>
        <td colspan='3' style='padding: 12px;'>Jumlah Bayaran (RM) </td>
        <td style='padding: 12px;'>" . number_format($jumlah_harga, 2) . "</td>
    </tr>" ;
echo "</table>";
?> <br>
<form action='tempah-sah.php' method='POST'>
<table align='center' border='1' width='50%' style="border-collapse: collapse; font-family: Arial, sans-serif; font-size: 14px; margin-top: 20px; background-color: #fff0f5; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
<tr style="background-color: #ffe6f2; color: #ff69b4; font-weight: bold;">
    <td style="padding: 12px;">Jenis Tempahan</td>
    <td style="padding: 12px;">
        <select name='jenistempan' style="padding: 8px; border: 1px solid #ffb6c1; border-radius: 4px; width: 100%;">
            <option>BUNGKUS</option>
            <?php
                 for($i=1; $i<=10; $i++){
                    echo "<option>Meja $i </option>";
                 } ?>
        </select>
    </td>
</tr>
<tr style="background-color: #ffe6f2; color: #ff69b4; font-weight: bold;">
    <td style="padding: 12px;">Sahkan Tempahan</td>
    <td style="padding: 12px;">
        <input type='submit' value='SAH TEMPAHAN' style="padding: 10px 15px; background-color: #ff69b4; color: white; border: none; border-radius: 4px; cursor: pointer; transition: background-color 0.3s ease;" onmouseover="this.style.backgroundColor='#ff1493';" onmouseout="this.style.backgroundColor='#ff69b4';">
    </td>
</tr>
</table>
</form>

<?php } ?>