<?php
# Memulakan fungsi session dan memanggil fail connection & header.php
session_start();
include('header.php');
include('connection.php');
include('kawalan-admin.php');

if(isset($_POST['tarikh_semasa'])){
    $tarikhsemasa = $_POST['tarikh_semasa'];
}else{
    $tarikhsemasa = date("Y-m-d");
}

# Dapatkan Senarai tarikh
$sqltarikh = "SELECT DATE(tarikh) AS tarikh, count(*) as bilangan
FROM resit
GROUP BY DATE(tarikh)
ORDER BY DATE(tarikh) DESC";
$laktarikh = mysqli_query($condb,$sqltarikh);

# dapatkan semua senarai tempahan
$sql = "SELECT *,
    (SELECT sum(tempahan.kuantiti * tempahan.hargaasal)
    from tempahan
    WHERE tempahan.noresit=resit.noresit) AS jum
    FROM resit 
    where resit.tarikh like '%$tarikhsemasa%'
    ORDER BY resit.tarikh DESC";
$laksql = mysqli_query($condb,$sql);
?>

<h3 style="text-align: center; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #ff69b4; 
font-size: 28px; margin-bottom: 20px;">Laporan Tempahan</h3>
<form action='' method='POST' style="text-align: center; margin-bottom: 30px;">
    <label for='tarikh_semasa' style="font-size: 16px; font-weight: bold; margin-right: 10px; color: #ff69b4;">Pilih Tarikh:</label>
    <select name='tarikh_semasa' id='tarikh_semasa' style="padding: 8px; border: 1px solid #ffb6c1; border-radius: 4px; 
    margin-right: 10px; background-color: #fff0f5;">
        <option value='<?= $tarikhsemasa ?>' style="background-color: #fff0f5;">
            <?= date_format(date_create($tarikhsemasa),"d/m/Y"); ?></option>
        <option disabled>Pilih Tarikh Lain Di bawah</option>
        <?php while($mm = mysqli_fetch_array($laktarikh)): ?>
            <option value='<?= $mm['tarikh'] ?>'>
                <?= date_format(date_create($mm['tarikh']),"d/m/Y") ?>
            </option>
        <?php endwhile; ?>
    </select>
    <input type='submit' value='PAPAR' style="padding: 8px 15px; background-color: #ff69b4; color: white; border: none; 
    border-radius: 4px; cursor: pointer; transition: background-color 0.3s ease;" onmouseover="this.style.backgroundColor='#ff1493';" 
    onmouseout="this.style.backgroundColor='#ff69b4';">
</form>

<!-- Memaparkan senarai tempahan berdasarkan tarikh -->
<table align='center' border='1' width='80%' style="border-collapse: collapse; margin: 0 auto; font-family: Arial, sans-serif; 
font-size: 14px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); border-radius: 8px; overflow: hidden; background-color: #fff0f5;">
    <tr align='center' style="background-color: #ff69b4; color: white; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">
        <td>No Resit</td>
        <td>Tarikh</td>
        <td>Status<br>Tempahan</td>
        <td>Jumlah<br>Bayaran (RM)</td>
        <td>Tindakan</td>
    </tr>

<?php while($m = mysqli_fetch_array($laksql)){ ?>

<tr align='center' style="background-color: #ffffff; transition: background-color 0.3s ease;" 
onmouseover="this.style.backgroundColor='#fff0f5';" onmouseout="this.style.backgroundColor='#ffffff';">
    <td align='left' style="padding: 12px; border: 1px solid #ffb6c1;">
        <?php
        echo "<b><u>".$m['noresit']."</u></b><br>";

        # mendapatkan data tempahan
        $sqlpaparmenu ="select* from tempahan, menu
        where tempahan.idmenu     = menu.idmenu
        and tempahan.noresit      = '".$m['noresit']."' ";
        $lakpaparmenu = mysqli_query($condb,$sqlpaparmenu);

        $menu="<br>";
        while($mm=mysqli_fetch_array($lakpaparmenu)){
           echo $mm['namamenu']." ( ".$mm['kuantiti']." X RM
               ".$mm['hargaasal'].")<br>";
        }
        ?>
    </td>
    <td style="padding: 12px; border: 1px solid #ffb6c1;">
        <?php
        $tarikh=date_create($m['tarikh']);
        echo "Tarikh : ".
                           date_format($tarikh,"d/m/Y")."<br>
                 Masa : ". date_format($tarikh,"H:i:s") ;
        ?>
    </td>
    <td style="padding: 12px; border: 1px solid #ffb6c1;">
        <?= $m['statustemp']."<br><i>".$m['jenistemp']."</i>" ?>
    </td>
    <td style="padding: 12px; border: 1px solid #ffb6c1;">
        <?= number_format($m['jum'], 2) ?>
    </td>
    <td style="padding: 12px; border: 1px solid #ffb6c1;">
       <?php
       if($m['statustemp']=='SIAP'){
           echo "&#9989;";
     }else {
        echo "<a href='tempah-siap.php?noresit=".$m['noresit']."' style='text-decoration: none; color: #ff1493; 
        font-weight: bold;'>&#10060;</a>";
     }
     ?>
    </td>
</tr>
<?php } ?>
</table>