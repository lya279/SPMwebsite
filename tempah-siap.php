<?php
# Memulakan fungsi session
session_start();
include('connection.php');

# mengambil data GET
$noresit = $_GET['noresit'];

# Menukar status tempahan siap
$sql    =    "update resit set statustemp ='SIAP' where noresit = '$noresit'";
$lak    =    mysqli_query($condb,$sql);

# Menyemak proses menukar status tempahan
if(mysqli_affected_rows($condb) == 1){
    die("<script>
        alert('Kemaskini Berjaya');
        window.location.href='laporan.php';
    </script>");
}else{
    die("<script>
        alert('Kemaskini Gagal');
        window.location.href='laporan.php';
    </script>");
}
?>