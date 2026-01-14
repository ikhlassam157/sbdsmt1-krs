<?php
session_start();

$user = $_SESSION['user'];

if($user['role'] != 'superadmin'){
    header('location: ../index.php');
}

$menuAktif = 'data_krs';

include "../koneksi.php";

// Ambil id mhs dari krs.php
$ambilId = $_GET['id_detail'];


// Query tampil
$queryKRS = $koneksi->query("SELECT prodi.nama_prodi, matkul.*, krs.* FROM krs 
                            JOIN users ON krs.id_mhs = users.id_user
                            JOIN matkul ON matkul.id_mk = krs.id_mk
                            JOIN prodi ON matkul.id_prodi = prodi.id_prodi WHERE krs.id_mhs = $ambilId");

$querySKS = $koneksi->query("SELECT SUM(matkul.sks) AS total_sks FROM krs JOIN matkul ON krs.id_mk = matkul.id_mk WHERE krs.id_mhs = $ambilId");
$totalSKS = $querySKS->fetch_assoc();

// Query hapus
if(isset($_POST['delete'])){
    $hapus = $_POST['id'];
    $queryHapus = $koneksi->query("DELETE FROM krs WHERE id_krs = $hapus");
    if($queryHapus){
        header("location: detail_krs.php?id_detail=$ambilId");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail KRS</title>
    <link rel="stylesheet" href="../asset/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../asset/css/user.css">
    <link rel="stylesheet" href="../asset/css/menu.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <style>

    </style>
</head>
<body>
    <nav class="ps-5">
        <h2>KRS Online</h2>
    </nav>
    <div class="row m-0">
        <?php include '../asset/menu.php' ?>
        <div class="main col-10">
            <div class="box shadow-sm p-5">
                <div class="d-flex gap-3 align-items-center">
                    <a href="krs.php" class="fs-2" style="color: #62109F;"><i class="bi bi-arrow-left-circle-fill"></i></a>
                    <h2 class="m-0">Detail KRS</h2>
                </div>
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
                            <th style="width:50%">Mata Kuliah</th>
                            <th>SKS</th>
                            <th style="width:30%">Program Studi</th>
                            <th>Aksi</th>
                        </tr>
                        <?php
                            $no = 1;
                            while($resultKRS = $queryKRS->fetch_assoc()){
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $resultKRS['nama_matkul']; ?></td>
                            <td><?= $resultKRS['sks']; ?></td>
                            <td><?= $resultKRS['nama_prodi']; ?></td>
                            <td>
                                <form method="post" action="" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                    <input type="hidden" name="id" value="<?= $resultKRS['id_krs']; ?>">
                                    <button type="submit" name="delete" value="Hapus" class="hapus"><i class="bi bi-trash-fill"></i></button>
                                </form>
                            </td>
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