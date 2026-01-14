<?php
session_start();

$user = $_SESSION['user'];

if($user['role'] != 'superadmin'){
    header('location: ../index.php');
}

$menuAktif = 'dosen';

include "../koneksi.php";

// Query tampil
$queryTampil = $koneksi->query("SELECT*FROM dosen");

// Query insert
if(isset($_POST['insert'])){
    $nip = $_POST['nip'];
    $nama = $_POST['nama'];
    $jk = $_POST['jk'];
    $queryDup = $koneksi->query("SELECT*FROM dosen WHERE nip = '$nip'");
    if($queryDup->num_rows > 0){
        echo ("<script>alert('NIP tidak boleh sama !')</script>");
    } else {
        $queryInsert = $koneksi->query("INSERT INTO dosen (nip, nama_dosen, jenis_kelamin) VALUES ('$nip','$nama','$jk')");
        if($queryInsert){
            header('location: data_dosen.php');
        }
    }
}

// Query hapus
if(isset($_POST['delete'])){
    $hapus = $_POST['id'];
    $queryHapus = $koneksi->query("DELETE FROM dosen WHERE id_dosen = $hapus");
    if($queryHapus){
        header ('location: data_dosen.php');
    } else {
        echo ("<script>alert('Gagal menghapus')</script>");
    }
}

// Query ambil id
$edit = null;
if(isset($_GET['edit'])){
    $idE = $_GET['edit'];
    $queryAmbil = $koneksi->query("SELECT*FROM dosen WHERE id_dosen = $idE");
    $edit = $queryAmbil->fetch_assoc();
}

// Query update
if(isset($_POST['update'])){
    $update = $_POST['id'];
    $nip = $_POST['nip'];
    $nama = $_POST['nama'];
    $jk = $_POST['jk'];
    $queryDup = $koneksi->query("SELECT*FROM dosen WHERE nip = '$nip' AND id_dosen != $update");
    if($queryDup->num_rows > 0){
        echo ("<script>alert('NIP tidak boleh sama !')</script>");
    } else {
        $queryUpdate = $koneksi->query("UPDATE dosen SET nip = '$nip', nama_dosen = '$nama', jenis_kelamin = '$jk' WHERE id_dosen = $update");
        if($queryUpdate){
            header('location: data_dosen.php');
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dosen</title>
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
                <h3>Data Dosen</h3>
                <button class="btn-tambah" id="btn-open">Tambah Data</button>
            </div>
            <hr class="my-4">
            <table class="table text-center">
                <tr>
                    <th>No</th>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Jenis Kelamin</th>
                    <th>Aksi</th>
                </tr>
                <tr>
                <?php
                    $no = 1;
                    while($result = $queryTampil->fetch_assoc()){ 
                ?>
                    <td><?= $no++ ?></td>
                    <td><?= $result['nip']; ?></td>
                    <td><?= $result['nama_dosen']; ?></td>
                    <td><?= ($result['jenis_kelamin'] == 'L') ? 'Laki Laki' : 'Perempuan'; ?></td>
                    <td class="aksi">
                        <a href="?edit=<?= $result['id_dosen']; ?>" class="edit"><i class="bi bi-pen-fill"></i></a>
                        <form method="post" action="" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                            <input type="hidden" name="id" value="<?= $result['id_dosen']; ?>">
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
                        <label>NIP</label><br>
                        <input type="text" name="nip" required>
                    </div>
        
                    <div class="form-input">
                        <label>Nama</label><br>
                        <input type="text" name="nama" required>
                    </div>

                    <div class="form-input">
                        <label>Jenis Kelamin</label><br>
                        <select name="jk" required>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
        
                    <br>
                    <div class="tombol">
                        <button type="submit" name="insert">Tambah</button>
                        <a href="data_dosen.php">Batal</a>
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
                            <input type="hidden" name="id" value="<?= $edit['id_dosen']; ?>">

                            <div class="form-input">
                                <label>NIP</label><br>
                                <input type="text" name="nip" value="<?= $edit['nip']; ?>">
                            </div>
                
                            <div class="form-input">
                                <label>Nama</label><br>
                                <input type="text" name="nama" value="<?= $edit['nama_dosen']; ?>">
                            </div>

                            <div class="form-input">
                                <label>Jenis Kelamin</label><br>
                                <select name="jk">
                                    <option value="L" <?= ($edit['jenis_kelamin'] == 'L') ? 'selected' : ''; ?>>Laki-laki</option>
                                    <option value="P" <?= ($edit['jenis_kelamin'] == 'P') ? 'selected' : ''; ?>>Perempuan</option>
                                </select>
                            </div>
                
                            <br>
                            <div class="tombol">
                                <button type="submit" name="update">Update</button>
                                <a href="data_dosen.php">Batal</a>
                            </div>
                        </form>
                    </div>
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
    <script src="vendor/js/jquery.min.js"></script>
    <script src="asset/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>