<?php
session_start();

$user = $_SESSION['user'];

$menuAktif = 'profile';

include "koneksi.php";


// Query tampil
$queryTampil = $koneksi->query("SELECT users.*, prodi.nama_prodi, kelas.kelas FROM users 
                                JOIN prodi ON users.id_prodi = prodi.id_prodi 
                                JOIN kelas ON users.id_kelas = kelas.id_kelas WHERE id_user = '$user[id_user]'");

$result = $queryTampil->fetch_assoc();

// Query update
if(isset($_POST['update'])){
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telp = $_POST['telp'];
    $queryUpdate = $koneksi->query("UPDATE users SET nama_mhs = '$nama', email = '$email', telp = '$telp' WHERE id_user = '$user[id_user]'");
    if($queryUpdate){
        header('location: profile.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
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
            <div class="box shadow-sm p-5">
                <h2>Profile</h2>
                <hr class="my-3" style="color: #62109F; opacity: 1; height: 1.2px;">
                <form method="post" action="" class="d-flex flex-column gap-2">
                    <div class="form-profile w-100 d-flex gap-3 justify-content-between">
                        <div class="prodi w-50">
                            <label>Program Studi</label>
                            <input type="text" value="<?= $result['nama_prodi'] ?>" readonly>
                        </div>
                        <div class="kelas w-50">
                            <label>Kelas</label>
                            <input type="text" value="<?= $result['kelas'] ?>" readonly>
                        </div>
                    </div>
                    <div class="form-profile">
                        <div class="nim">
                            <label>NIM</label>
                            <input type="text" value="<?= $result['nim'] ?>" readonly>
                        </div>
                    </div>
                    <div class="form-profile">
                        <div class="nama">
                            <label>Nama</label>
                            <input type="text" name="nama" value="<?= $result['nama_mhs'] ?>">
                        </div>
                    </div>
                    <div class="form-profile">
                        <div class="email">
                            <label>Email</label>
                            <input type="email" name="email" value="<?= $result['email'] ?>">
                        </div>
                    </div>
                    <div class="form-profile">
                        <div class="telpon">
                            <label>Telepon</label>
                            <input type="text" name="telp" value="<?= $result['telp'] ?>">
                        </div>
                    </div>
                    <div class="form-profile">
                        <div class="jk">
                            <label>Jenis Kelamin</label>
                            <input type="text" value="<?= ($result['jenis_kelamin'] == 'L') ? "Laki Laki" : "Perempuan" ?>" readonly>
                        </div>
                    </div>
                    <button type="submit" name="update" class="btn-profile" onclick="return confirm('Yakin untuk menyimpan?')">Simpan</button>
                </form>
            </div>
            
            <p class="footer">
                &copy; Copyright 2026 - Final Project SBD
            </p>
        </div>
    </div>

    <script src="asset/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>