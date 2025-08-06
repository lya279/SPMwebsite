<?php
# Memulakan fungsi session
session_start();
include('header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sushi Website</title>
    <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        /* Body Styling */
        body {
            font-family: Arial, sans-serif;
            overflow-x: hidden;
            background-image: url('gambar/pink.jpg'); /* Sushi background image */
            background-size: cover; /* Ensure it covers the entire page */
            background-position: center; /* Center the image */
            background-repeat: no-repeat; /* Prevent repeating */
            background-attachment: fixed; /* Fix the background so it doesn't scroll */
            height: 100vh; /* Full viewport height */
            margin: 0; /* Remove default margin */
            padding: 0; /* Remove default padding */
        }
        /* Slide-in Animation */
        .slide-in-left {
            transform: translateX(-100%);
            opacity: 0;
            transition: transform 1.5s ease-in-out, opacity 1.5s ease-in-out;
        }
        .slide-in-left.active {
            transform: translateX(0);
            opacity: 1;
        }
        /* Banner Container Styling */
        .banner-container {
            display: flex;
            justify-content: center; /* Center horizontally */
            align-items: center; /* Center vertically */
            min-height: 400px; /* Minimum height for the banner */
            max-height: 600px; /* Maximum height for the banner */
            overflow: hidden; /* Prevent overflow */
            margin: 20px auto; /* Add spacing around the banner */
            width: 90%; /* Make it responsive */
            max-width: 1200px; /* Limit maximum width */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2); /* Add subtle shadow */
        }
        /* Banner Image Styling */
        .banner-container img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Ensure the image covers the container without distortion */
            border-radius: 10px; /* Optional: Add rounded corners */
        }
    </style>
</head>
<body>
    <!-- Memaparkan Gambar promosi -->
    <div class="slide-in-left banner-container">
        <img src='gambar/sushi-banner.jpg' alt='Sushi Banner'>
    </div>
    <?php include('footer.php'); ?>
    <script>
        // Add the 'active' class to trigger the slide-in effect
        window.onload = function() {
            const elements = document.querySelectorAll('.slide-in-left');
            elements.forEach(element => {
                element.classList.add('active');
            });
        };
    </script>
</body>
</html>