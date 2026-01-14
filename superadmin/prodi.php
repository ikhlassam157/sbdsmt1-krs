<?php
session_start();

$user = $_SESSION['user'];

if($user['role'] != 'superadmin'){
    header('location: ../index.php');
}

$menuAktif = 'prodi';

include "../koneksi.php";

// Query tampil
$queryTampil = $koneksi->query("SELECT*FROM prodi");

// Query insert
if(isset($_POST['insert'])){
    $nama = $_POST['nama'];
    $queryDup = $koneksi->query("SELECT*FROM prodi WHERE nama_prodi = '$nama'");
    if($queryDup->num_rows > 0){
        echo ("<script>alert('Program studi tidak boleh sama')</script>");
    } else {
        $queryInsert = $koneksi->query("INSERT INTO prodi (nama_prodi) VALUES ('$nama')");
        if($queryInsert){
            header('location: prodi.php');
        }
    }
}

// Query hapus
if(isset($_POST['delete'])){
    $hapus = $_POST['id'];
    $queryHapus = $koneksi->query("DELETE FROM prodi WHERE id_prodi = $hapus");
    if($queryHapus){
        header ('location: prodi.php');
    } else {
        echo ("<script>alert('Gagal menghapus')</script>");
    }
}

// Query ambil id
$edit = null;
if(isset($_GET['edit'])){
    $idE = $_GET['edit'];
    $queryAmbil = $koneksi->query("SELECT*FROM prodi WHERE id_prodi = $idE");
    $edit = $queryAmbil->fetch_assoc();
}

// Query update
if(isset($_POST['update'])){
    $update = $_POST['id'];
    $nama = $_POST['nama'];
    $queryDup = $koneksi->query("SELECT*FROM prodi WHERE nama_prodi = '$nama' AND id_prodi != $update");
    if($queryDup->num_rows > 0){
        echo ("<script>alert('Program studi tidak boleh sama')</script>");
    } else {
        $queryUpdate = $koneksi->query("UPDATE prodi SET nama_prodi = '$nama' WHERE id_prodi = $update");
        if($queryUpdate){
            header('location: prodi.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prodi</title>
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
                <h3>Program Studi</h3>
                <button class="btn-tambah" id="btn-open">Tambah Data</button>
            </div>
            <hr class="my-4">
            <table class="table text-center">
                <tr>
                    <th>No</th>
                    <th>Program Studi</th>
                    <th>Aksi</th>
                </tr>
                <tr>
                <?php
                    $no = 1;
                    while($result = $queryTampil->fetch_assoc()){ 
                ?>
                    <td><?= $no++ ?></td>
                    <td><?= $result['nama_prodi']; ?></td>
                    <td class="aksi">
                        <a href="?edit=<?= $result['id_prodi']; ?>" class="edit"><i class="bi bi-pen-fill"></i></a>
                        <form method="post" action="" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                            <input type="hidden" name="id" value="<?= $result['id_prodi']; ?>">
                            <button type="submit" name="delete" value="Hapus" class="hapus"><i class="bi bi-trash-fill"></i></button>
                        </form>
                    </td>
                </tr>
                <?php }; ?>
                <p class="footer">
                    &copy; Copyright 2026 - Final Project SBD
                </p>
            </table>
    
            <!-- Popup insert-->
            <div class="modal" id="pop" style="display: none;">
                <div class="modal-content">
                    <h3>Tambah Data</h3>
                    <form action="" method="post">
                        <div class="form-input">
                            <label>Nama Prodi</label><br>
                            <input type="text" name="nama">
                        </div>
                        <br>
                        <div class="tombol">
                            <button type="submit" name="insert">Tambah</button>
                            <a href="prodi.php">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
    
            <!-- Popup edit-->
            <?php if ($edit) { ?>
                <div class="modal">
                    <div class="modal-content">
                        <h3>Edit Data</h3>
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $edit['id_prodi'] ?>">
                            <div class="form-input">
                                <label>Nama Prodi</label><br>
                                <input type="text" name="nama" value="<?= $edit['nama_prodi'] ?>">
                            </div>
                            <br>
                            <div class="tombol">
                                <button type="submit" name="update">Update</button>
                                <a href="prodi.php">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

    <script>
        document.getElementById('btn-open').addEventListener("click", function(){
            document.getElementById('pop').style.display = 'flex';

        })
    </script>
    <script src="vendor/js/jquery.min.js"></script>
    <script src="../asset/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>