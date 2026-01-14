<?php
session_start();

$user = $_SESSION['user'];

if($user['role'] != 'superadmin'){
    header('location: ../index.php');
}

$menuAktif = 'superadmin';

include "../koneksi.php";

// Query tampil
$queryTampil = $koneksi->query("SELECT*FROM users WHERE role = 'superadmin'");

// Query insert
if(isset($_POST['insert'])){
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $queryDup = $koneksi->query("SELECT*FROM users WHERE nim = '$username'");
    if($queryDup->num_rows > 0){
        echo ("<script>alert('Username tidak boleh sama !')</script>");
    } else {
        $queryInsert = $koneksi->query("INSERT INTO users (nim, password, role) VALUES ('$username','$password', 'superadmin')");
        if($queryInsert){
            header('location: data_superadmin.php');
        }
    }
}

// Query hapus
if(isset($_POST['delete'])){
    $hapus = $_POST['id'];
    $queryHapus = $koneksi->query("DELETE FROM users WHERE id_user = $hapus");
    if($queryHapus){
        header ('location: data_superadmin.php');
    } else {
        echo ("<script>alert('Gagal menghapus')</script>");
    }
}

// Query ambil id
$edit = null;
if(isset($_GET['edit'])){
    $idE = $_GET['edit'];
    $queryAmbil = $koneksi->query("SELECT*FROM users WHERE id_user = $idE");
    $edit = $queryAmbil->fetch_assoc();
}

// Query update
if(isset($_POST['update'])){
    $update = $_POST['id'];
    $username = $_POST['username'];
    $queryDup = $koneksi->query("SELECT*FROM users WHERE nim = '$username' AND id_user != $update");
    if($queryDup->num_rows > 0){
        echo ("<script>alert('Username tidak boleh sama !')</script>");
    } else {
        $queryUpdate = $koneksi->query("UPDATE users SET nim = '$username' WHERE id_user = $update");
        if($queryUpdate){
            header('location: data_superadmin.php');
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Superadmin</title>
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
                <h3>Data Superadmin</h3>
                <button class="btn-tambah" id="btn-open">Tambah Data</button>
            </div>
            <hr class="my-4">
            <table class="table text-center">
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Aksi</th>
                </tr>
                <tr>
                <?php
                    $no = 1;
                    while($result = $queryTampil->fetch_assoc()){ 
                ?>
                    <td><?= $no++ ?></td>
                    <td><?= $result['nim']; ?></td>
                    <td class="aksi">
                        <a href="?edit=<?= $result['id_user']; ?>" class="edit"><i class="bi bi-pen-fill"></i></a>
                        <form method="post" action="" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                            <input type="hidden" name="id" value="<?= $result['id_user']; ?>">
                            <button type="submit" name="delete" value="Hapus" class="hapus"><i class="bi bi-trash-fill"></i></button>
                        </form>
                    </td>
                </tr>
                <?php }; ?>
            </table>
        
            <!-- Popup insert-->
            <div class="modal" id="pop" style="display: none;">
                <div class="modal-content">
                    <h3>Tambah Data</h3>
                    <form action="" method="post">
        
                    <div class="form-input">
                        <label>Username</label><br>
                        <input type="text" name="username" required>
                    </div>
        
                    <div class="form-input">
                        <label>Password</label><br>
                        <input type="password" name="password" id="pass" required>
                        <p onclick="pass()" class="eye-pw"><i class="bi bi-eye"></i></p>
                    </div>
        
                    <br>
                    <div class="tombol">
                        <button type="submit" name="insert">Tambah</button>
                        <a href="data_superadmin.php">Batal</a>
                    </div>
                    </form>
                </div>
            </div>
        
            <!-- Popup edit-->
            <?php if ($edit) { ?>
                <div class="modal">
                    <div class="modal-content">
                        <h3>Edit Data</h3>
                        <form action="" method="post">
                            <input type="hidden" name="id" value="<?= $edit['id_user']; ?>">

                            <div class="form-input">
                                <label>Username</label><br>
                                <input type="text" name="username" value="<?= $edit['nim']; ?>">
                            </div>
                
                            <br>
                            <div class="tombol">
                                <button type="submit" name="update">Update</button>
                                <a href="data_superadmin.php">Batal</a>
                            </div>
                        </form>
                </div>
            <?php } ?>

            <p class="footer">
                &copy; Copyright 2026 - Final Project SBD
            </p>
        </div>
    </div>

    <script>
        document.getElementById('btn-open').addEventListener("click", function(){
            document.getElementById('pop').style.display = 'flex';
        })
    </script>
    <script src="../asset/js/login.js"></script>
    <script src="vendor/js/jquery.min.js"></script>
    <script src="asset/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>