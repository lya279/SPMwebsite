<?php
# Memulakan fungsi session dan memanggil fail header.php
session_start();

include('connection.php');

if(!isset($_SESSION['orders'])){
    die("<script>
        alert('Cart anda kosong');
        window.location.href='menu.php';
    </script>");
} else {
    # dapatkan bilangan setiap elemen 
    $frekuensi = array_count_values($_SESSION['orders']);

    # Filter elemen yang muncul lebih dari satu kali
    $sama = array_filter($frekuensi, function($count) {
        return $count >= 1;
    });

    # Menjana no resit ( gabung 3 digit notel + tarikh masa)
    $noresit = substr($_SESSION['notel'],0,3).date("jnyHis");

    # Memasukkan data ke dalam jadual resit
    $sqlresit  =  "insert into resit
    (noresit, notel,jenistemp,statustemp)
    values
('$noresit','".$_SESSION['notel']."','".$_POST['jenistempan']."','Dalam Proses')
    ";
    $lakresit  = mysqli_query($condb, $sqlresit);

    # Mendapatkan data menu dan menyimpankannya dalam jadual tempahan
    foreach($sama as $key => $bil) {
        $sqlCARI   =  "select* from menu where idmenu = '$key'";
        $lak       =  mysqli_query($condb,$sqlCARI);
        $m         =  mysqli_fetch_array($lak);

        $sqltempah =  "insert into tempahan set
                      noresit          =    '$noresit',
                      idmenu           =    '$key',
                      hargaasal        =    '".$m['harga']."',
                      kuantiti          =    '$bil' ";
        $laktempah =  mysqli_query($condb,$sqltempah);
    }

# Memadam nilai pembolehubah session
unset($_SESSION['orders']);

echo "<script>alert('Tempahan Selesai');
window.location.href='tempah-resit.php?noresit=$noresit';
</script>";

}

?>
