<?php
# memulakan fungsi session
session_start();

# memanggil fail header, kawalan-admin
include('header.php');
include('kawalan-admin.php');
?>

<!-- Tajuk Laman -->
<div style="background-color: pink; padding: 20px; border-radius: 10px;">
    <h3 style="text-align: center;">Muat Naik Data Pengguna (*.txt)</h3>

    <!-- Borang untuk meMUAT NAIK fail -->
    <form action='' method='POST' enctype='multipart/form-data' style="text-align: center;">
        <h3><b>Sila Pilih Fail txt yang ingin diupload</b></h3>
        <input type='file' name='data_pengguna' style="margin-bottom: 10px;">
        <br>
        <button type='submit' name='upload' style="padding: 10px 20px; background-color: #ff69b4; color: white;
         border: none; border-radius: 5px; cursor: pointer;">MUAT NAIK</button>
    </form>
</div>

<?php include ('footer.php'); ?>

<!-- Bahagian Memproses Data yang diMUAT NAIK -->
<?PHP
# data validation : menyemak kewujudan data dari borang
if (isset($_POST['upload']))
{
    # memanggil fail connection
    include ('connection.php');

    # mengambil nama sementara fail
    $namafailsementara=$_FILES["data_pengguna"]["tmp_name"];

    # mengambil nama fail
    $namafail=$_FILES['data_pengguna']['name'];

    # mengambil jenis fail
    $jenisfail=pathinfo($namafail,PATHINFO_EXTENSION);

    # menguji jenis fail dan saiz fail
    if($_FILES["data_pengguna"]["size"]>0 AND $jenisfail=="txt")
    {
        # membuka fail yang diambil
        $fail_data_pengguna=fopen($namafailsementara,"r");

        $bil =0;
        # mendapatkan data dari fail baris demi baris
        while (!feof($fail_data_pengguna))
        {
            # mengambil data sebaris sahaja bg setiap pusingan
            $ambilbarisdata = fgets($fail_data_pengguna);

            # memecahkan baris data mengikut tanda pipe
            $pecahkanbaris = explode("|",$ambilbarisdata);

            # selepas pecahan tadi akan diumpukan kepada 3 pembolehubah
            list($notel,$nama,$password) = $pecahkanbaris;

            $pilih = mysqli_query($condb,"select * from pengguna where notel='".$notel."'");
            if(mysqli_num_rows($pilih)==1){
                echo "<script>
                     alert ('notel $notel di fail txt telah ada di pangkalan data.
                            TUKAR NOTEL DALAM FAIL TXT');
                        </script> ";
            } else {

                # arahan SQL untuk menyimpan data
                $arahan_sql_simpan="insert into pengguna
                (notel, nama, password, tahap) values
                ('$notel','$nama','$password','ADMIN')";

                # memasukkan data kedalam jadual pengguna
                $laksana_arahan_simpan=mysqli_query($condb, $arahan_sql_simpan);
                $bil++;
            }
        }
        # menutup fail txt yang dibuka 
        fclose($fail_data_pengguna);

        echo"<script>
                alert('Import fail Data Selesai. Sebanyak $bil data telah disimpan');
                window.location.href='pengguna-senarai.php';
            </script>";
    }
    else
    {
        # jika fail yang diMUAT NAIK kosong atau tersalah format.
        echo "<script>alert('hanya fail berformat txt sahaja dibenarkan');</script>";
    }
}
?>