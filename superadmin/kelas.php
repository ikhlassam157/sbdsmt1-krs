<?php
session_start();

$user = $_SESSION['user'];

if($user['role'] != 'superadmin'){
    header('location: ../index.php');
}

$menuAktif = 'kelas';

include "../koneksi.php";

// Query dosen
$dosen = [];
$queryDosen = $koneksi->query("SELECT*FROM dosen");
while ($row = $queryDosen->fetch_assoc()){
    $dosen[] = $row;
}

// Query tampil
$queryTampil = $koneksi->query("SELECT kelas.*, dosen.* FROM kelas JOIN dosen ON kelas.id_dosen = dosen.id_dosen");

// Query insert
if(isset($_POST['insert'])){
    $kelas = $_POST['kelas'];
    $dosen = $_POST['dosen'];
    $queryDup = $koneksi->query("SELECT*FROM kelas WHERE kelas = '$kelas'");
    if($queryDup->num_rows > 0){
        echo ("<script>alert('Nama kelas tidak boleh sama !'); window.location='kelas.php';</script>");
    } else {
        $queryInsert = $koneksi->query("INSERT INTO kelas (kelas, id_dosen) VALUES ('$kelas', $dosen)");
        if($queryInsert){
            header('location: kelas.php');
        }
    }
}

// Query hapus
if(isset($_POST['delete'])){
    $hapus = $_POST['id'];
    $queryHapus = $koneksi->query("DELETE FROM kelas WHERE id_kelas = $hapus");
    if($queryHapus){
        header ('location: kelas.php');
    } else {
        echo ("<script>alert('Gagal menghapus')</script>");
    }
}

// Query ambil id
$edit = null;
if(isset($_GET['edit'])){
    $idE = $_GET['edit'];
    $queryAmbil = $koneksi->query("SELECT kelas.*, dosen.* FROM kelas JOIN dosen ON kelas.id_dosen = dosen.id_dosen WHERE kelas.id_kelas = $idE");
    $edit = $queryAmbil->fetch_assoc();
}

// Query update
if(isset($_POST['update'])){
    $update = $_POST['id'];
    $kelas = $_POST['kelas'];
    $dosen = $_POST['dosen'];
    $queryDup = $koneksi->query("SELECT*FROM kelas WHERE kelas = '$kelas' AND id_kelas != $update");
    if($queryDup->num_rows > 0){
        echo ("<script>alert('Nama kelas tidak boleh sama !'); window.location='kelas.php';</script>");
    } else {
        $queryUpdate = $koneksi->query("UPDATE kelas SET kelas = '$kelas', id_dosen = $dosen WHERE id_kelas = $update");
        if($queryUpdate){
            header('location: kelas.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelas</title>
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
                <h3>Kelas</h3>
                <button class="btn-tambah" id="btn-open">Tambah Data</button>
            </div>
            <hr class="my-4">
            <table class="table text-center">
                <tr>
                    <th>No</th>
                    <th>Kelas</th>
                    <th>Dosen Pembimbing</th>
                    <th>Aksi</th>
                </tr>
                <tr>
                <?php
                    $no = 1;
                    while($result = $queryTampil->fetch_assoc()){ 
                ?>
                    <td><?= $no++ ?></td>
                    <td><?= $result['kelas']; ?></td>
                    <td><?= $result['nama_dosen']; ?></td>
                    <td class="aksi">
                        <a href="?edit=<?= $result['id_kelas']; ?>" class="edit"><i class="bi bi-pen-fill"></i></a>
                        <form method="post" action="" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                            <input type="hidden" name="id" value="<?= $result['id_kelas']; ?>">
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
                            <label>Kelas</label>
                            <input type="text" name="kelas" required>
                        </div>

                        <div class="form-input">
                            <label>Dosen Pembimbing</label>
                            <select name="dosen">
                                <?php foreach($dosen as $d){ ?>
                                <option value="<?= $d['id_dosen']; ?>"><?= $d['nama_dosen']; ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <br>
                        <div class="tombol">
                            <button type="submit" name="insert">Tambah</button>
                            <a href="kelas.php">Batal</a>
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
                            <input type="hidden" name="id" value="<?= $edit['id_kelas'] ?>">

                            <div class="form-input">
                                <label>Kelas</label>
                                <input type="text" name="kelas" value="<?= $edit['kelas'] ?>" required>
                            </div>

                            <div class="form-input">
                                <label>Dosen Pembimbing</label>
                                <select name="dosen">
                                    <?php foreach($dosen as $d){ ?>
                                    <option value="<?= $d['id_dosen']; ?>" <?= ($edit['id_dosen'] == $d['id_dosen']) ? 'selected' : ''; ?>><?= $d['nama_dosen']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <br>
                            <div class="tombol">
                                <button type="submit" name="update">Update</button>
                                <a href="kelas.php">Batal</a>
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