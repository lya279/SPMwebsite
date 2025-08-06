<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sushilicious Restoran</title>
    <link rel="stylesheet" href="w3.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Allerta+Stencil">
    <style>
    .w3-allerta {
    font-family: "Allerta Stencil", Sans-serif;
    }
    </style>
  </head>
<body>

<!-- tajuk -->
<div class="w3-container w3-teal w3-center">
  <h1 class='w3-allerta'><b>Sushilicous Restoran<b><h1>
</div>
<!-- menu -->
<div class="w3-bar w3-black">
<?php
# Untuk memaparkan bilangan pada cart
if(isset($_SESSION['orders'])){
   $bil = "<span style='color:red;'>[".count($_SESSION['orders'])."]</span>";
} else { $bil = ""; } ?>

<?php if (!empty($_SESSION['tahap'])){ ?>
  <!-- Menu admin : dipaparkan sekiranya admin telah login -->
    <?php if ($_SESSION['tahap'] == "ADMIN"){ ?>
        <a class='w3-bar-item w3-button' href='menu.php'>Menu</a>

        <div class='w3-dropdown-hover'>
    <button class="w3-button">Tempah</button>
    <div class='w3-dropdown-content w3-bar-block w3-card-4'>
      <a class='w3-bar-item w3-button' href='tempah-cart.php'>Cart<?= $bil ?></a>
      <a class='w3-bar-item w3-button' href='tempah-sejarah.php'>Sejarah Tempahan</a>
  </div>
</div>
       

       <div class='w3-dropdown-hover'>
    <button class="w3-button">Senarai</button>
    <div class='w3-dropdown-content w3-bar-block w3-card-4'>
      <a  class='w3-bar-item w3-button' href='pengguna-senarai.php'>Senarai Pengguna</a>
      <a  class='w3-bar-item w3-button' href='menu-senarai.php'>Senarai menu</a>
  </div>
</div>
       
       <a class='w3-bar-item w3-button'href='laporan.php'>Laporan Tempahan</a>
       <a class='w3-bar-item w3-button' href='logout.php'>Logout</a>
     <?php } elseif ($_SESSION['tahap'] == "PEMBELI"){ ?>
      <!-- Menu pembeli : dipaparkan sekiranya pembeli telah login -->
       <a class='w3-bar-item w3-button' href='menu.php'>Menu</a>
    
       <div class='w3-dropdown-hover'>
    <button class="w3-button">Tempah</button>
    <div class='w3-dropdown-content w3-bar-block w3-card-4'>
      <a class='w3-bar-item w3-button' href='tempah-cart.php'>Cart<?= $bil ?></a>
      <a class='w3-bar-item w3-button' href='tempah-sejarah.php'>Sejarah Tempahan</a>
  </div>
</div>

       <a class='w3-bar-item w3-button'href='logout.php'>Logout</a>
     <?php } ?>

<?php } else { ?>
   <!-- menu Laman Utama : dipaparkan sekiranya admin atau pembeli tidak login -->
     <a class='w3-bar-item w3-button' href='index.php'>Laman Utama</a>
     <a class='w3-bar-item w3-button' href='login.php'>Log Masuk</a>
     <a class='w3-bar-item w3-button' href='signup.php'>Daftar Sini</a>
<?php } ?>
</nav> 
<article align='left'>


</div>

<!-- isikandungan -->
 <div class='w3-container'>

       <h1>isikandungan</h1>

</div>
<!-- footer -->
<div class="w3-container w3-teal">
  <h5 class='w3-text-yellow'>© 2025 Sushilicous. Semua Hak Cipta Terpelihara. Dibangunkan dengan ❤️ oleh Team SushiTech.</h5>
  <p class='w3-tiny'>📍 Alamat: Jalan Anjung, Kuala Lumpur</p>
  <p class='w3-tiny'>📞 Hubungi Kami: +6013490754</p>
  <p class='w3-tiny'>📧 Email: support@sushilicious.com</p>
  <p class='w3-tiny'>🕒 Setiap Hari: 10:00 AM - 10:00 PM</p>
  <p class='w3-tiny'> 📲 Ikuti kami: Facebook | Instagram | Tiktok : Sushilicious Sushi</p>
</div>
</body>
</html>