<?php
session_start();

include "koneksi.php";

$user = $_SESSION['user'];
$userId = $_SESSION['user']['id_user'];


if($user['role'] != 'mhs'){
    header('location: superadmin/prodi.php');
}

$menuAktif = 'krs';

// Query krs
$queryKRS = $koneksi->query("SELECT prodi.nama_prodi, matkul.* FROM users 
                            JOIN matkul ON matkul.id_prodi = users.id_prodi 
                            JOIN prodi ON matkul.id_prodi = prodi.id_prodi WHERE users.id_user = $userId");

// Query user
$queryUser = $koneksi->query("SELECT users.*, kelas.kelas, prodi.nama_prodi, dosen.nama_dosen FROM users 
                            JOIN kelas ON users.id_kelas = kelas.id_kelas
                            JOIN prodi ON users.id_prodi = prodi.id_prodi 
                            JOIN dosen ON dosen.id_dosen = kelas.id_dosen WHERE users.id_user = $userId");
$resultUser = $queryUser->fetch_assoc();


// Query insert
if(isset($_POST['insert'])){
    $id_mk = $_POST['insert'];
    $querySama = $koneksi->query("SELECT*FROM krs WHERE id_mk = $id_mk AND id_mhs = $userId");
    if($querySama->num_rows > 0){
        echo "<script> alert('KRS sudah ada'); window.location='krs.php';</script>";
    } else {
        $queryCheck = $koneksi->query("SELECT IFNULL(SUM(matkul.sks), 0) AS total_sks FROM krs JOIN matkul ON krs.id_mk = matkul.id_mk WHERE krs.id_mhs = $userId");
        $dataTotal = $queryCheck->fetch_assoc();
        $total = $dataTotal['total_sks'];

        $queryTotalSKS = $koneksi->query("SELECT sks FROM matkul WHERE id_mk = $id_mk");
        $dataSKS = $queryTotalSKS->fetch_assoc();
        $sks = $dataSKS['sks'];

        if (($total + $sks) > 24) {
            echo "<script> alert('Total SKS melebihi batas maksimum 24 SKS'); window.location='krs.php'; </script>";
        } else {
            $queryInsert = $koneksi->query("INSERT INTO krs (id_mk, id_mhs) VALUES ($id_mk, $userId)");
            if($queryInsert){
                echo "<script> alert('Berhasil menambahkan'); window.location='krs.php'; </script>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KRS</title>
    <link rel="stylesheet" href="asset/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="asset/css/menu.css">
    <link rel="stylesheet" href="asset/css/user.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
</head>
<body>
    <nav class="ps-5">
        <h2>KRS Online</h2>
    </nav>
    <div class="row m-0">
        <?php include "asset/menu.php"; ?>
        <div class="main col-10">
            <div class="box shadow-sm p-5" style="padding-top: 2rem;">
                <h2>Kartu Rencana Studi</h2>
                <hr class="bg-secondary">
                <table class="user-data my-4">
                    <tr>
                        <td>Nama</td>
                        <td>: <?= $resultUser['nama_mhs']; ?></td>
                    </tr>
                    <tr>
                        <td>NIM</td>
                        <td >: <?= $resultUser['nim']; ?></td>
                    </tr>
                    <tr>
                        <td>Prodi</td>
                        <td>: <?= $resultUser['nama_prodi']; ?></td>
                    </tr>
                    <tr>
                        <td>Kelas</td>
                        <td>: <?= $resultUser['kelas']; ?></td>
                    </tr>
                    <tr>
                        <td>Dosen Pembimbing</td>
                        <td>: <?= $resultUser['nama_dosen']; ?></td>
                    </tr>
                </table>
                
                <form method="post" action="" class="krs-data p-3 border border-2 border-secondary w-50 rounded-2">
                    <table class="w-100 table table-responsive overflow-scroll text-center">
                        <tr>
                            <th>No</th>
                            <th style="width:30%">Program Studi</th>
                            <th style="width:50%">Mata Kuliah</th>
                            <th>SKS</th>
                            <th>Aksi</th>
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
                            <td><button type="submit" name="insert" class="btn-krs" value="<?= $resultKRS['id_mk']; ?>"><i class="bi bi-plus-circle-fill"></i></button></td>
                        </tr>
                        <?php } ?>
                    </table>
                </form>
            </div>
            
            <p class="footer">
                &copy; Copyright 2026 - Final Project SBD
            </p>
        </div>

    <script src="asset/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>