<?php
session_start();

include "../koneksi.php";

$user = $_SESSION['user'];

if($user['role'] != 'superadmin'){
    header('location: ../index.php');
}

$menuAktif = 'data_krs';

// Query tampil
$queryKRS = $koneksi->query("SELECT users.*, prodi.nama_prodi FROM users JOIN prodi ON prodi.id_prodi = users.id_prodi");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KRS</title>
    <link rel="stylesheet" href="../asset/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../asset/css/menu.css">
    <link rel="stylesheet" href="../asset/css/superadmin.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
</head>
<body>
    <nav class="ps-5">
        <h2>KRS Online</h2>
    </nav>
    <div class="row m-0">
        <?php include "../asset/menu.php"; ?>
        <div class="main col-10">
            <div class="d-flex justify-content-between">
                <h3>Kartu Rencana Studi</h3>
            </div>
            <hr class="my-4">
            <table class="table text-center">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Program Studi</th>
                    <th>Total SKS</th>
                    <th>Aksi</th>
                </tr>
                <?php
                    $no = 1;
                    while($resultKRS = $queryKRS->fetch_assoc()){
                        ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $resultKRS['nama_mhs']; ?></td>
                    <td><?= $resultKRS['nim']; ?></td>
                    <td><?= $resultKRS['nama_prodi']; ?></td>
                    <?php
                        $idMhs = $resultKRS['id_user'];
                        $querySKS = $koneksi->query("SELECT SUM(matkul.sks) AS total_sks FROM krs JOIN matkul ON krs.id_mk = matkul.id_mk WHERE krs.id_mhs = $idMhs");
                        $totalSKS = $querySKS->fetch_assoc();
                    ?>
                    <td><?= $totalSKS['total_sks'] ? $totalSKS['total_sks'] : 0; ?></td>
                    <td class="aksi">
                        <form action="detail_krs.php?id_detail=<?= $resultKRS['id_user']; ?>" method="post">
                            <button type="submit" class="edit py-1"><i class="bi bi-eye-fill"></i></button>
                        </form>

                        <form action="tambah_krs.php?id_tambah=<?= $resultKRS['id_user']; ?>" method="post">
                            <button type="submit" class="tambah py-1"><i class="bi bi-plus-circle-fill"></i></button>
                        </form>
                        </td>
                </tr>
                <?php } ?>
            </table>

            <p class="footer">
                &copy; Copyright 2026 - Final Project SBD
            </p>
        </div>
</body>
</html>