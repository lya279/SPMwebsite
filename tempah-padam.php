<?php
# Memulakan session
session_start();

# MenCARI id menu pada tatasusunan SESSION['order']
$key = array_search($_GET['idmenu'], $_SESSION['orders']);

# Jika ada, buang id menu tersebut menggunakan unset
if ($key !== false) {
    unset($_SESSION['orders'][$key]);
}
# menyusun semula indeks elemen dalam tatasusunan SESSION['order']
$_SESSION['orders'] = array_values($_SESSION['orders']);

echo"<script>window.location.href='tempah-cart.php';</script>";
?>