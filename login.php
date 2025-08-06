<?php
# Memulakan fungsi session dan memanggil fail header.php
session_start();
include('header.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restoran Sushilicous - Login</title>
    <link rel="stylesheet" href="w3.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Allerta+Stencil">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Bungee&display=swap" rel="stylesheet">
    <style>
        /* Custom Font */
        .w3-allerta {
            font-family: "Bungee", Sans-serif;
        }

        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Page Background Styling */
        body {
            background-image: url('gambar/pink.jpg'); /* Sushi photo as background */
            background-size: cover; /* Cover the entire page */
            background-position: center; /* Center the image */
            background-repeat: no-repeat; /* Prevent repeating */
            font-family: Arial, sans-serif;
            margin: 0; /* Remove default margin */
            padding: 0; /* Remove default padding */
            height: 100vh; /* Full viewport height */
        }

        /* Form Container Styling */
        .form-container {
            background-color: rgba(255, 240, 245, 0.9); /* Semi-transparent pink background */
            padding: 20px 30px;
            border-radius: 10px; /* Rounded corners */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2); /* Subtle shadow */
            width: 100%;
            max-width: 400px; /* Limit maximum width */
            margin: 20px auto; /* Center the form */
            transform: translateY(-100%); /* Start off-screen above */
            opacity: 0; /* Start invisible */
            transition: transform 1s ease-in-out, opacity 1s ease-in-out; /* Smooth animation */
        }

        /* Animation Trigger Class */
        .form-container.active {
            transform: translateY(0); /* Bring into view */
            opacity: 1; /* Make visible */
        }

        /* Heading Styling */
        h3 {
            text-align: center;
            color: #ff69b4; /* Pink heading */
            margin-bottom: 20px;
        }

        /* Paragraph Styling */
        p {
            text-align: center;
            color: #ff69b4; /* Pink description */
            margin-bottom: 20px;
        }

        /* Input Field Styling */
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 5px 0 15px 0;
            border: 1px solid #ffb6c1; /* Light pink border */
            border-radius: 5px; /* Rounded corners */
            font-size: 16px;
        }

        /* Submit Button Styling */
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #ff69b4; /* Pink background for submit button */
            border: none;
            border-radius: 5px; /* Rounded corners */
            color: white; /* White text */
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease; /* Smooth hover effect */
        }

        /* Hover Effect for Submit Button */
        input[type="submit"]:hover {
            background-color: #ff1493; /* Darker pink on hover */
        }

        /* Error Message Styling (Optional) */
        .error-message {
            color: red;
            text-align: center;
            margin-top: 10px;
        }

        /* Show Password Checkbox Styling */
        .show-password {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 10px;
            color: #ff69b4; /* Pink checkbox label */
        }

        .show-password input[type="checkbox"] {
            margin-right: 10px;
        }

        /* Footer Styling */
        .w3-container.w3-teal {
            background-color: #FFDDEE !important; /* Pink pastel background */
            color: #ff69b4 !important; /* Pink text */
            padding: 20px;
            text-align: center;
        }

        /* Footer Text Styling */
        .w3-container.w3-teal h5 {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 18px;
            margin-bottom: 10px;
            color: #ff69b4 !important; /* Pink heading */
        }

        .w3-container.w3-teal p {
            font-size: 12px;
            margin: 5px 0;
            color: #ff69b4 !important; /* Pink text */
        }
    </style>
</head>

<body>
    <!-- Isi Kandungan -->
    <div class="w3-container">
        <!-- Bahagian Borang (Form) Login -->
        <div class="form-container" id="login-form">
            <h3>Daftar Masuk Pengguna (LOGIN)</h3>
            <p>Sila Lengkapkan Maklumat di bawah</p>
            <form action="" method="POST">
                No Telefon:<br>
                <input required type="text" name="notel" placeholder="Masukkan nombor telefon"><br>
                Kata Laluan:<br>
                <input required type="password" id="password" name="password" placeholder="Masukkan kata laluan"><br>
                <div class="show-password">
                    <input type="checkbox" onclick="togglePasswordVisibility()"> Tunjukkan Kata Laluan
                </div>
                <input type="submit" value="LOG MASUK">
            </form>
            <?php
            # Bahagian proses login
            if (!empty($_POST)) {
                # Memanggil fail connection
                include('connection.php');
                # Mengambil data daripada borang (form)
                $notel = $_POST['notel'];
                $password = $_POST['password'];
                # Arahan SQL untuk login (CARIan dalam table pengguna)
                $sql = "SELECT * FROM pengguna
                    WHERE notel = '$notel'
                    LIMIT 1";
                # Melaksanakan Arahan SQL
                $laksana = mysqli_query($condb, $sql);
                # Menyemak jika terdapat data pengguna yang login
                if (mysqli_num_rows($laksana) == 1) {
                    # Login berjaya + ambil data pengguna
                    $m = mysqli_fetch_array($laksana);

                    $passwordDB = $m['password'];
                    $sahkan = password_verify($password, $passwordDB);
                    echo $sahkan;
                    if ($sahkan) {
                        $_SESSION['notel'] = $m['notel'];
                        $_SESSION['tahap'] = $m['tahap'];
                        echo "Diterima!";
                        echo "<script>window.location.href='menu.php';</script>";
                    } else {
                        echo "<p class='error-message'>Login Gagal<br>";
                    }

                    # Buka fail menu.php
                    // echo "<script>window.location.href='menu.php';</script>";
                } else {
                    # Login gagal. Papar mesej ralat
                    echo "<p class='error-message'>Login Gagal<br>";
                    echo "Semak No Telefon dan Kata Laluan</p>";
                }
            }
            ?>
        </div>
    </div>
    <!-- Footer -->
    <div class="w3-container w3-teal w3-center">
        <h5 class="w3-text-yellow">© 2025 Sushilicous. Semua Hak Cipta Terpelihara. Dibangunkan dengan ❤ oleh Team SushiTech.</h5>
        <p class="w3-tiny">📍 Alamat: Jalan Anjung, Kuala Lumpur</p>
        <p class="w3-tiny">📞 Hubungi Kami: +6013490754</p>
        <p class="w3-tiny">📧 Email: support@sushilicious.com</p>
        <p class="w3-tiny">🕒 Setiap Hari: 10:00 AM - 10:00 PM</p>
        <p class="w3-tiny">📲 Ikuti kami: Facebook | Instagram | Tiktok : Sushilicious Sushi</p>
    </div>
    <script>
        // JavaScript function to toggle password visibility
        function togglePasswordVisibility() {
         const passwordField = document.getElementById("password");
            if (passwordField.type === "password") {
                passwordField.type = "text";
            } else {
                passwordField.type = "password";
            }
        }

        // Add the 'active' class to trigger the float-in effect
        window.onload = function() {
            const loginForm = document.getElementById('login-form');
            setTimeout(() => {
                loginForm.classList.add('active');
            }, 200); // Delay the animation slightly for better effect
        };
    </script>
</body>

</html>