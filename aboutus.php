<?php
session_start();

$user = $_SESSION['user'];

$menuAktif = 'aboutus';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="asset/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="asset/css/user.css">
    <link rel="stylesheet" href="asset/css/menu.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
</head>
<body>
    <nav class="ps-5">
        <h2>KRS Online</h2>
    </nav>
    <div class="row m-0">
        <?php include 'asset/menu.php' ?>
        <div class="main col-10">
            <div class="d-flex flex-column align-items-center" style="gap: 4rem;">
                <div class="atas">
                    <h3 class="fw-bold">Aplikasi KRS Online</h3>
                    <p class="text-center">Anggota Kelompok:</p>
                </div>
                <div class="bawah d-flex" style="gap: 6rem;">
                    <div class="d-flex flex-column justify-content-center align-items-center">
                        <img src="https://student.amikompurwokerto.ac.id/foto_siswa/25SA11A021.jpg" alt="">
                        <span>25SA11A021</span>
                        <span class="fw-bold">Pria Ikhlas Sambada</span>
                    </div>
                    <div class="d-flex flex-column justify-content-center align-items-center">
                        <img src="https://student.amikompurwokerto.ac.id/foto_siswa/25SA11A005.jpg" alt="">
                        <span>25SA11A005</span>
                        <span class="fw-bold">Mochamad Farhans</span>
                    </div>
                    <div class="d-flex flex-column justify-content-center align-items-center">
                        <img src="https://student.amikompurwokerto.ac.id/foto_siswa/25SA11A028.jpg" alt="">
                        <span>25SA11A028</span>
                        <span class="fw-bold">Hendro Panji Tri Utomo</span>
                    </div>
                    <div class="d-flex flex-column justify-content-center align-items-center">
                        <img src="https://img.freepik.com/premium-vector/default-avatar-profile-icon-social-media-user-image-gray-avatar-icon-blank-profile-silhouette-vector-illustration_561158-3383.jpg?semt=ais_hybrid&w=740&q=80" alt="">
                        <span>25SA11A025</span>
                        <span class="fw-bold">Evita Dewi Purwasih</span>
                    </div>
                </div>
            </div>
            
            <p class="footer">
                &copy; Copyright 2026 - Final Project SBD
            </p>
        </div>
    </div>

    <script src="asset/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>