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
    <title>Restoran Sushilicous - Sign Up</title>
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
            background-image: url('gambar/pink.jpg'); /* Pink background image */
            background-size: cover; /* Ensures the image covers the entire page */
            background-position: center; /* Centers the image */
            background-repeat: no-repeat; /* Prevents the image from repeating */
            font-family: Arial, sans-serif;
            margin: 0; /* Remove default margin */
            padding: 0; /* Remove default padding */
            height: 125vh; /* Full viewport height */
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
        <div class="form-container" id="signup-form">
            <h3>Pendaftaran Pembeli Baru</h3>
            <h3>(SIGN UP)</h3>
            <p>Sila Lengkapkan Maklumat di bawah</p>
            <form action="" method="POST">
                Nama:<br>
                <input required type="text" name="nama" placeholder="Masukkan nama anda" aria-label="Nama"><br>
                No Telefon:<br>
                <input required type="text" name="notel" placeholder="Masukkan nombor telefon" aria-label="No Telefon"><br>
                Kata Laluan:<br>
                <input required type="password" id="katalaluan" name="katalaluan" placeholder="Masukkan kata laluan"
                 aria-label="Kata Laluan"><br>
                <div class="show-password">
                    <input type="checkbox" onclick="togglePasswordVisibility()"> Tunjukkan Kata Laluan
                </div>
                <input type="submit" value="SIMPAN">
            </form>
            <p>Sudah ada akaun? <a href="login.php">Log masuk di sini</a>.</p>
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
    <?php
    # Bahagian proses signup
    if (!empty($_POST)) {
        # Memanggil fail connection
        include('connection.php');
        # Mengambil data daripada borang (form)
        $nama = $_POST['nama'];
        $notel = $_POST['notel'];
        $katalaluan = $_POST['katalaluan'];
        # Data validation: had atas
        if (strlen($notel) > 16 || strlen($notel) < 10 || !ctype_digit($notel)) {
            die("<script>
                alert('No Telefon Tidak Sah. Sila masukkan antara 10 hingga 15 digit.');
                location.href='signup.php';
            </script>");
        }
        # Semak notel dah wujud atau belum
        $sql_semak = "SELECT notel FROM pengguna WHERE notel = ?";
        $stmt_semak = $condb->prepare($sql_semak);
        $stmt_semak->bind_param("s", $notel);
        $stmt_semak->execute();
        $result_semak = $stmt_semak->get_result();
        if ($result_semak->num_rows == 1) {
            die("<script>
                alert('No Telefon telah digunakan. Sila guna No Telefon yang lain');
                location.href='signup.php';
            </script>");
        }
        # Hash the password
        $hashed_password = password_hash($katalaluan, PASSWORD_DEFAULT);
        # Proses menyimpan data menggunakan Prepared Statement
        $sql_simpan = "INSERT INTO pengguna (notel, nama, password, tahap) VALUES (?, ?, ?, 'PEMBELI')";
        $stmt_simpan = $condb->prepare($sql_simpan);
        $stmt_simpan->bind_param("sss", $notel, $nama, $hashed_password);
        if ($stmt_simpan->execute()) {
            echo "<script>
                alert('Pendaftaran Berjaya');
                location.href='login.php';
            </script>";
        } else {
            echo "<p class='error-message'>Pendaftaran Gagal. Sila cuba lagi.</p>";
            error_log($stmt_simpan->error); // Log the error
        }
    }
    ?>
    <script>
        // JavaScript function to toggle password visibility
        function togglePasswordVisibility() {
            const passwordField = document.getElementById("katalaluan");
            if (passwordField.type === "password") {
                passwordField.type = "text";
            } else {
                passwordField.type = "password";
            }
        }

        // Add the 'active' class to trigger the float-in effect
        window.onload = function() {
            const signupForm = document.getElementById('signup-form');
            setTimeout(() => {
                signupForm.classList.add('active');
            }, 200); // Delay the animation slightly for better effect
        };
    </script>
</body>

</html>