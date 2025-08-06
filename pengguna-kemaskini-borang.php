<?php
# Memulakan fungsi session
session_start();

# Memanggil fail header dan fail kawalan-admin.php
include('header.php');
include('kawalan-admin.php');
include('connection.php');

# Menyemak kewujudan data GET. Jika data GET empty, buka fail pengguna-senarai.php
if(empty($_GET)) {
    die("<script>window.location.href='pengguna-senarai.php';</script>");
}

# Mendapatkan data daripada pangkalan data
$sql        =  "select* from pengguna where notel = '".$_GET['notel']."'";
$laksana    =   mysqli_query($condb, $sql);
$m          =   mysqli_fetch_array($laksana);
?>

<h3 style="text-align: center; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #ff69b4; font-size: 24px; margin-top: 20px;">Kemaskini Pengguna</h3>

<form action='pengguna-kemaskini-proses.php?notel_lama=<?= $_GET['notel'] ?>' method='POST' style="max-width: 500px; margin: 0 auto; padding: 20px; background-color: #fff0f5; border-radius: 10px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
    <label for="nama" style="font-weight: bold; color: #ff69b4;">Nama:</label><br>
    <input type='text' name='nama' id="nama" value='<?= $m['nama'] ?>' required style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ffb6c1; border-radius: 8px; font-size: 14px;">

    <label for="notel" style="font-weight: bold; color: #ff69b4;">No Telefon:</label><br>
    <input type='text' name='notel' id="notel" value='<?= $m['notel'] ?>' required style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ffb6c1; border-radius: 8px; font-size: 14px;">

    <label for="password" style="font-weight: bold; color: #ff69b4;">Kata Laluan:</label><br>
    <input type='text' name='password' id="password" value='<?= $m['password'] ?>' required style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ffb6c1; border-radius: 8px; font-size: 14px;">

    <label for="tahap" style="font-weight: bold; color: #ff69b4;">Tahap:</label><br>
    <select name='tahap' id="tahap" style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ffb6c1; border-radius: 8px; font-size: 14px;">
        <option value='<?= $m['tahap'] ?>'><?= $m['tahap'] ?></option>
        <?php
        # Proses memaparkan senarai tahap dalam bentuk drop down list
        $arahan_sql_tahap       =  "select tahap from pengguna group by tahap order by tahap";
        $laksana_arahan_tahap   =  mysqli_query($condb,$arahan_sql_tahap);

        while($n=mysqli_fetch_array($laksana_arahan_tahap)) {
            if($n['tahap'] != $m['tahap']){
                echo "<option value='".$n['tahap']."'>".$n['tahap']."</option>";
            }
        }
        ?>
    </select><br>

    <input type='submit' value='Kemaskini' style="width: 100%; padding: 12px; background-color: #ff69b4; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; transition: background-color 0.3s ease;" onmouseover="this.style.backgroundColor='#ff1493';" onmouseout="this.style.backgroundColor='#ff69b4';">
</form>
<?php include ('footer.php'); ?>