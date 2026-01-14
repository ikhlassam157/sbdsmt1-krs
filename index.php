<?php
session_start();

if(!isset($_SESSION['user'])){
    header('location: login.php');
}

$user = $_SESSION['user'];

$menuAktif = 'index';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="asset/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="asset/css/user.css">
    <link rel="stylesheet" href="asset/css/menu.css">
</head>
<body>
    <nav class="ps-5">
        <h2>KRS Online</h2>
    </nav>
    <div class="row m-0">
        <?php include "asset/menu.php" ?>
        <div class="main col-10">
            <div class="d-flex justify-content-between">
                <div class="kiri">
                    <h3>Selamat Datang, <br> <span><?= $user['nama_mhs']; ?></span></h3>
                    <p class="mt-4">Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium officiis voluptates, quae recusandae necessitatibus laudantium ut blanditiis ad placeat tenetur aliquid deserunt, dolore nemo commodi quisquam esse aut sunt ab. Doloremque quo, optio illo perferendis asperiores mollitia maxime molestiae. Dolorum sequi dicta a harum qui vel sunt quisquam? Totam minima praesentium soluta fuga dignissimos autem facilis in harum voluptatibus ea?</p>
                </div>
                <img src="asset/img/Wavy_Tech-04_Single-11.jpg" alt="" width="500px">
            </div>
            
            <p class="footer">
                &copy; Copyright 2026 - Final Project SBD
            </p>
        </div>
    </div>

    <script src="asset/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>