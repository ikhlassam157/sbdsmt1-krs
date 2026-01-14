<?php
session_start();

$user = $_SESSION['user'];

if($user['role'] != 'superadmin'){
    header('location: ../index.php');
}

$menuAktif = 'mahasiswa';

include "../koneksi.php";

// Query tampil
$queryTampil = $koneksi->query("SELECT m.*, k.kelas, p.nama_prodi FROM users m JOIN kelas k ON k.id_kelas = m.id_kelas JOIN prodi p ON p.id_prodi = m.id_prodi WHERE role = 'mhs' GROUP BY m.id_user");

// Query dosen
$dosen = [];
$query = $koneksi->query("SELECT*FROM dosen");
while ($row = $query->fetch_assoc()) {
    $dosen[] = $row;
}
// Query prodi
$prodi = [];
$query = $koneksi->query("SELECT*FROM prodi");
while ($row = $query->fetch_assoc()) {
    $prodi[] = $row;
}
// Query kelas
$kelas = [];
$query = $koneksi->query("SELECT*FROM kelas");
while ($row = $query->fetch_assoc()) {
    $kelas[] = $row;
}

// Query insert
if(isset($_POST['insert'])){
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];
    $email = $_POST['email'];
    $telp = $_POST['telp'];
    $kelas = $_POST['kelas'];
    $jk = $_POST['jk'];
    $queryDup = $koneksi->query("SELECT*FROM users WHERE nim = '$nim'");
    if($queryDup->num_rows > 0){
        echo ("<script>alert('NIM tidak boleh sama !'); window.location='data_mahasiswa.php'</script>");
    } else {
        $queryInsert = $koneksi->query("INSERT INTO users (nim, nama_mhs, password, id_prodi, email, telp, id_kelas, jenis_kelamin) VALUES ('$nim','$nama', '$nim', $prodi, '$email', '$telp', $kelas, '$jk')");
        if($queryInsert){
            header('location: data_mahasiswa.php');
        }
    }
}

// Query hapus
if(isset($_POST['delete'])){
    $hapus = $_POST['id'];
    $queryHapus = $koneksi->query("DELETE FROM users WHERE id_user = $hapus");
    if($queryHapus){
        header ('location: data_mahasiswa.php');
    } else {
        echo ("<script>alert('Gagal menghapus')</script>");
    }
}

// Query ambil id
$edit = null;
if(isset($_GET['edit'])){
    $idE = $_GET['edit'];
    $queryAmbil = $koneksi->query("SELECT m.*, k.kelas, p.nama_prodi FROM users m JOIN kelas k ON k.id_kelas = m.id_kelas JOIN prodi p ON p.id_prodi = m.id_prodi WHERE id_user = $idE");
    $edit = $queryAmbil->fetch_assoc();
}

// Query update
if(isset($_POST['update'])){
    $update = $_POST['id'];
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];
    $email = $_POST['email'];
    $telp = $_POST['telp'];
    $kelas = $_POST['kelas'];
    $jk = $_POST['jk'];
    $queryDup = $koneksi->query("SELECT*FROM users WHERE nim = '$nim' AND id_user != $update");
    if($queryDup->num_rows > 0){
        echo ("<script>alert('NIM tidak boleh sama !'); window.location='data_mahasiswa.php'</script>");
    } else {
        $queryUpdate = $koneksi->query("UPDATE users SET nim = '$nim', nama_mhs = '$nama', id_prodi = $prodi, email = '$email', telp = '$telp', id_kelas = $kelas, jenis_kelamin = '$jk' WHERE id_user = $update");
        if($queryUpdate){
            header('location: data_mahasiswa.php');
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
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
                <h3>Data Mahasiswa</h3>
                <button class="btn-tambah" id="btn-open">Tambah Data</button>
            </div>
            <hr class="my-4">
            <table class="table text-center">
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Program Studi</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Kelas</th>
                    <th>Jenis Kelamin</th>
                    <th>Aksi</th>
                </tr>
                <tr>
                <?php
                    $no = 1;
                    while($result = $queryTampil->fetch_assoc()){ 
                ?>
                    <td style="width: 7%;"><?= $no++ ?></td>
                    <td><?= $result['nim']; ?></td>
                    <td><?= $result['nama_mhs']; ?></td>
                    <td><?= $result['nama_prodi']; ?></td>
                    <td><?= $result['email']; ?></td>
                    <td><?= $result['telp']; ?></td>
                    <td><?= $result['kelas']; ?></td>
                    <td><?= ($result['jenis_kelamin'] == 'L') ? 'Laki Laki' : 'Perempuan'; ?></td>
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
                <div class="modal-content" style="width: 600px;">
                    <h3>Insert Data</h3>
                    <form action="" method="post">
                        
                        <div class="form-input">
                            <label>NIM</label><br>
                            <input type="text" name="nim" required>
                        </div>

                        <div class="form-input">
                            <label>Nama</label><br>
                            <input type="text" name="nama" required>
                        </div>

                        <div class="d-flex gap-3">
                            <div class="kiri w-100">
                                <div class="form-input">
                                    <label>Program Studi</label><br>
                                    <select name="prodi" required>
                                        <?php foreach($prodi as $p){ ?>
                                        <option value="<?= $p['id_prodi']; ?>"><?= $p['nama_prodi']; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="form-input">
                                    <label>Email</label><br>
                                    <input type="email" name="email">
                                </div>
                            </div>

                            <div class="kanan w-100">
                                <div class="form-input">
                                    <label>Kelas</label><br>
                                    <select name="kelas" required>
                                        <?php foreach($kelas as $k){ ?>
                                        <option value="<?= $k['id_kelas']; ?>"><?= $k['kelas']; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="form-input">
                                    <label>Telepon</label><br>
                                    <input type="text" name="telp">
                                    
                                </div>
                            </div>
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
                            <a href="data_mahasiswa.php">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        
            <!-- Popup edit-->
            <?php if ($edit) { ?>
                <div class="modal">
                    <div class="modal-content" style="width: 600px;">
                        <h3>Update Data</h3>
                        <form action="" method="post">
                            <input type="hidden" name="id" value="<?= $edit['id_user']; ?>">

                            <div class="form-input">
                                <label>NIM</label><br>
                                <input type="text" name="nim" value="<?= $edit['nim']; ?>"><br>
                            </div>

                            <div class="form-input">
                                <label>Nama</label><br>
                                <input type="text" name="nama" value="<?= $edit['nama_mhs']; ?>"><br>
                            </div>

                            <div class="d-flex gap-3">
                                <div class="kiri w-100">
                                    <div class="form-input">
                                        <label>Program Studi</label><br>
                                        <select name="prodi">
                                            <?php foreach($prodi as $p){ ?>
                                            <option value="<?= $p['id_prodi']; ?>" <?= ($edit['id_prodi'] == $p['id_prodi']) ? 'selected' : ''; ?>><?= $p['nama_prodi']; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
    
                                    <div class="form-input">
                                        <label>Email</label><br>
                                        <input type="email" name="email" value="<?= $edit['email']; ?>">
                                    </div>
                                </div>
    
                                <div class="kanan w-100">
                                    <div class="form-input">
                                        <label>Kelas</label><br>
                                        <select name="kelas">
                                            <?php foreach($kelas as $k){ ?>
                                            <option value="<?= $k['id_kelas']; ?>" <?= ($edit['id_kelas'] == $k['id_kelas']) ? 'selected' : ''; ?>><?= $k['kelas']; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>

                                    <div class="form-input">
                                        <label>Telepon</label><br>
                                        <input type="text" name="telp" value="<?= $edit['telp']; ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="form-input">
                                <label>Jenis Kelamin</label><br>
                                <select name="jk">
                                    <option value="L" <?= ($edit['jenis_kelamin'] == 'L') ? 'selected' : ''; ?>>Laki-laki</option>
                                    <option value="P" <?= ($edit['jenis_kelamin'] == 'P') ? 'selected' : ''; ?>>Perempuan</option>
                                </select>
                            </div>
                            
                            <br/>
                            <div class="tombol">
                                <button type="submit" name="update">Update</button>
                                <a href="data_mahasiswa.php">Batal</a>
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