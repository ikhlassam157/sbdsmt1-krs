<?php
session_start();

include "koneksi.php";

$user = $_SESSION['user'];
$userId = $_SESSION['user']['id_user'];

if($user['role'] != 'mhs'){
    header('location: superadmin/prodi.php');
}

$menuAktif = 'detail_krs';

// Query tampil
$queryKRS = $koneksi->query("SELECT prodi.nama_prodi, matkul.* FROM krs 
                            JOIN users ON krs.id_mhs = users.id_user
                            JOIN matkul ON matkul.id_mk = krs.id_mk
                            JOIN prodi ON matkul.id_prodi = prodi.id_prodi WHERE krs.id_mhs = $userId");

$querySKS = $koneksi->query("SELECT SUM(matkul.sks) AS total_sks FROM krs JOIN matkul ON krs.id_mk = matkul.id_mk WHERE krs.id_mhs = $userId");
$totalSKS = $querySKS->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail KRS</title>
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
            <div class="box shadow-sm p-5">
                <h2>Detail KRS</h2>
                <hr class="bg-secondary">
                <table class="user-data my-4 fw-bold">
                    <tr>
                        <td>Batas SKS</td>
                        <td>: 24</td>
                    </tr>
                    <tr>
                        <td>Total SKS</td>
                        <td>: <?= $totalSKS['total_sks'] ? $totalSKS['total_sks'] : 0; ?></td>
                    </tr>          
                </table>
                <div class="krs-detail p-3 border border-2 border-secondary w-100 rounded-2">
                    <table class="w-100 table table-responsive overflow-scroll text-center">
                        <tr>
                            <th>No</th>
                            <th style="width:30%">Program Studi</th>
                            <th style="width:50%">Mata Kuliah</th>
                            <th>SKS</th>
                        </tr>
                        <?php
                            $no = 1;
                            while($resultKRS = $queryKRS->fetch_assoc()){
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $resultKRS['nama_prodi']; ?></td>
                            <td><?= $resultKRS['nama_matkul']; ?></td>
                            <td><?= $resultKRS['sks']; ?></td>
                        </tr>
                        <?php } ?>
                    </table>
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