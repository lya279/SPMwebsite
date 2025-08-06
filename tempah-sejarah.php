<?php
# Memulakan fungsi session 
session_start();
include('header.php');
include('connection.php');
$menu="<br>";

# mendapatkan semua data tempahan pengguna yang ada.
$sql = "SELECT *,
(SELECT sum(tempahan.kuantiti * tempahan.hargaasal)
from tempahan
WHERE tempahan.noresit=resit.noresit) AS jum
FROM resit
WHERE notel ='".$_SESSION['notel']."'
ORDER BY resit.tarikh DESC";
$laksql = mysqli_query($condb,$sql);

# jika terdapat data GET['noresit] di url
if(isset($_GET['noresit'])):
     # Dapatkan menu yang telah ditempah 
     $sqlpaparmenu ="select* from tempahan, menu
     where tempahan.idmenu = menu.idmenu
     and tempahan.noresit ='".$_GET['noresit']."' ";
     $lakpaparmenu = mysqli_query($condb,$sqlpaparmenu);
     $menu="<br>";
while($mm=mysqli_fetch_array($lakpaparmenu)):
$menu=$menu.$mm['namamenu']." ( ".$mm['kuantiti']." X RM ".$mm['hargaasal']." )<br>";
    endwhile;
endif;
?>
<!-- Memaparkan sejarah tempahan individu -->
<h3 style="text-align: center; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #ff69b4; font-size: 24px; margin-bottom: 20px;">Sejarah Tempahan</h3>
<?php if(mysqli_num_rows($laksql) > 0 ){ ?>
<table align='center' border='1' width='50%' style="border-collapse: collapse; font-family: Arial, sans-serif; font-size: 14px; margin-top: 20px; background-color: #fff0f5; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
    <tr align='center' style="background-color: #ff69b4; color: white; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">
        <td>No Resit</td>
        <td>Tarikh</td>
        <td>Status<br>Tempahan</td>
        <td>Jumlah<br>Bayaran (RM)</td>
    </tr>

<?php while($m = mysqli_fetch_array($laksql)){ ?>

    <tr align='center' style="background-color: #ffffff; transition: background-color 0.3s ease;" onmouseover="this.style.backgroundColor='#fff0f5';" onmouseout="this.style.backgroundColor='#ffffff';">
        <td align='left' style="padding: 12px; border-bottom: 1px solid #ffb6c1;">
        <?php
echo"<a href='tempah-sejarah.php?noresit=".$m['noresit']."' style='text-decoration: none; color: #ff69b4; font-weight: bold;'>".$m['noresit']."</a>";
        if(isset($_GET['noresit']) and $m['noresit']==$_GET['noresit']) echo $menu;
        ?></td>
        <td style="padding: 12px; border-bottom: 1px solid #ffb6c1;"><?php
                $tarikh=date_create($m['tarikh']);
                echo "Tarikh : ".
                               date_format($tarikh,"d/m/Y")."<br>
                      Masa : ". date_format($tarikh,"H:i:s");
        ?></td>
        <td style="padding: 12px; border-bottom: 1px solid #ffb6c1;"><?= $m['statustemp']."<br><i>".$m['jenistemp']."</i>" ?></td>
        <td style="padding: 12px; border-bottom: 1px solid #ffb6c1;"><?= number_format($m['jum'], 2) ?></td>
    </tr>
<?php } } else { echo "<p align='center' style='font-family: Arial, sans-serif; font-size: 16px; color: #ff69b4; margin-top: 20px;'>Tiada Sejarah Tempahan</p>"; } ?>
</table>