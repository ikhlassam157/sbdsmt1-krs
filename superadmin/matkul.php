<?php
session_start();

$user = $_SESSION['user'];

if($user['role'] != 'superadmin'){
    header('location: ../index.php');
}

$menuAktif = 'matkul';

include "../koneksi.php";

// Query prodi
$prodi = [];
$queryProdi = $koneksi->query("SELECT*FROM prodi");
while ($row = $queryProdi->fetch_assoc()) {
    $prodi[] = $row;
}

// Query tampil
$queryTampil = $koneksi->query("SELECT matkul.*, prodi.nama_prodi FROM matkul JOIN prodi ON matkul.id_prodi = prodi.id_prodi");

// Query insert
if(isset($_POST['insert'])){
    $idProdi = $_POST['prodi'];
    $namaMk = $_POST['nama'];
    $sks = $_POST['sks'];
    $queryDup = $koneksi->query("SELECT*FROM matkul WHERE nama_matkul = '$namaMk' AND id_prodi = $idProdi");
    if($queryDup->num_rows > 0){
        echo ("<script>alert('Mata kuliah tidak boleh sama !')</script>");
    } else {
        $queryInsert = $koneksi->query("INSERT INTO matkul (nama_matkul, sks, id_prodi) VALUES ('$namaMk', $sks, $idProdi)");
        if($queryInsert){
            header('location: matkul.php');
        }
    }
}

// Query delete
if(isset($_POST['delete'])){
    $hapus = $_POST['id'];
    $queryHapus = $koneksi->query("DELETE FROM matkul WHERE id_mk = $hapus");
    if($queryHapus){
        header ('location: matkul.php');
    } else {
        echo ("<script>alert('Gagal menghapus')</script>");
    }
}

// Query ambil id
$edit = null;
if(isset($_GET['edit'])){
    $idE = $_GET['edit'];
    $queryAmbil = $koneksi->query("SELECT matkul.*, prodi.nama_prodi FROM matkul JOIN prodi ON matkul.id_prodi = prodi.id_prodi WHERE id_mk = $idE");
    $edit = $queryAmbil->fetch_assoc();
}

// Query update
if(isset($_POST['update'])){
    $update = $_POST['id'];
    $namaMk = $_POST['nama'];
    $sks = $_POST['sks'];
    $idProdi = $_POST['prodi'];
    $queryDup = $koneksi->query("SELECT*FROM matkul WHERE nama_matkul = '$namaMk' AND id_prodi = $idProdi AND id_mk != $update");
    if($queryDup->num_rows > 0){
        echo ("<script>alert('Mata kuliah tidak boleh sama !')</script>");
    } else {
        $queryUpdate = $koneksi->query("UPDATE matkul SET nama_matkul = '$namaMk', sks = $sks, id_prodi = $idProdi WHERE id_mk = $update");
        if($queryUpdate){
            header('location: matkul.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mata Kuliah</title>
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
                <h3>Mata Kuliah</h3>
                <button class="btn-tambah" id="btn-open">Tambah Data</button>
            </div>
            <hr class="my-4">
            <table class="table text-center">
                <tr>
                    <th>No</th>
                    <th>Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Program Studi</th>
                    <th>Aksi</th>
                </tr>
                <tr>
                <?php
                    $no = 1;
                    while($result = $queryTampil->fetch_assoc()){ 
                ?>
                    <td><?= $no++ ?></td>
                    <td><?= $result['nama_matkul']; ?></td>
                    <td><?= $result['sks']; ?></td>
                    <td><?= $result['nama_prodi']; ?></td>
                    <td class="aksi">
                        <a href="?edit=<?= $result['id_mk']; ?>" class="edit"><i class="bi bi-pen-fill"></i></a>
                        <form method="post" action="" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                            <input type="hidden" name="id" value="<?= $result['id_mk']; ?>">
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
                            <label>Nama Matkul</label><br>
                            <input type="text" name="nama">
                        </div>

                        <div class="form-input">
                            <label>Program Studi</label><br>
                            <select name="prodi">
                                <?php foreach($prodi as $p){ ?>
                                    <option value="<?= $p['id_prodi']; ?>"><?= $p['nama_prodi']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
            
                        <div class="form-input">
                            <label>SKS</label><br>
                            <input type="number" name="sks">
                        </div>
            
                        <br>
                        <div class="tombol">
                            <button type="submit" name="insert">Tambah</button>
                            <a href="matkul.php">Batal</a>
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
                            <input type="hidden" name="id" value="<?= $edit['id_mk'] ?>">
        
                            <div class="form-input">
                                <label>Nama Matkul</label>
                                <input type="text" name="nama" value="<?= $edit['nama_matkul'] ?>" required>
                            </div>

                            <div class="form-input">
                                <label>Program Studi</label><br>
                                <select name="prodi">
                                    <?php foreach($prodi as $p){ ?>
                                        <option value="<?= $p['id_prodi']; ?>" <?= $p['id_prodi'] == $edit['id_prodi'] ? 'selected' : '' ?>><?= $p['nama_prodi']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
        
                            <div class="form-input">
                                <label>SKS</label>
                                <input type="number" name="sks" value="<?= $edit['sks'] ?>" required>
                            </div>
        
                            <br>
                            <div class="tombol">
                                <button type="submit" name="update">Simpan</button>
                                <a href="matkul.php">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            <?php } ?>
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