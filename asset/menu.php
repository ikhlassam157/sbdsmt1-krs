<div class="sidebar col-2 px-4">
    <div class="top">
        <h5>MENU</h5>
        <div>
            <?php if($user['role'] == 'mhs'){ ?>
            <a href="index.php" class="list-menu <?= ($menuAktif == 'index') ? 'active' : '' ?>">
                <span><i class="bi bi-house-door-fill"></i></span>
                <p>Dashboard</p>
            </a>
            <a href="krs.php" class="list-menu <?= ($menuAktif == 'krs') ? 'active' : '' ?>">
                <span><i class="bi bi-file-earmark-plus-fill"></i></span>
                <p>Pengajuan KRS</p>
            </a>
            <a href="detail_krs.php" class="list-menu <?= ($menuAktif == 'detail_krs') ? 'active' : '' ?>">
                <span><i class="bi bi-file-earmark-text-fill"></i></span>
                <p>KRS</p>
            </a>
            <a href="aboutus.php" class="list-menu <?= ($menuAktif == 'aboutus') ? 'active' : '' ?>">
                <span><i class="bi bi-newspaper"></i></span>
                <p>About Us</p>
            </a>
            <a href="profile.php" class="list-menu <?= ($menuAktif == 'profile') ? 'active' : '' ?>">
                <span><i class="bi bi-person-circle"></i></span>
                <p>Profile</p>
            </a>
            
            <?php } else if($user['role'] == 'superadmin'){ ?>
            <a href="prodi.php" class="list-menu <?= ($menuAktif == 'prodi') ? 'active' : '' ?>">
                <span><i class="bi bi-easel-fill"></i></span>
                <p>Prodi</p>
            </a>
            <a href="matkul.php" class="list-menu <?= ($menuAktif == 'matkul') ? 'active' : '' ?>">
                <span><i class="bi bi-book-half"></i></span>
                <p>Mata Kuliah</p>
            </a>
            <a href="kelas.php" class="list-menu <?= ($menuAktif == 'kelas') ? 'active' : '' ?>">
                <span><i class="bi bi-door-open-fill"></i></span>
                <p>Kelas</p>
            </a>
            <a href="data_mahasiswa.php" class="list-menu <?= ($menuAktif == 'mahasiswa') ? 'active' : '' ?>">
                <span><i class="bi bi-file-earmark-person-fill"></i></span>
                <p>Mahasiswa</p>
            </a>
            <a href="data_dosen.php" class="list-menu <?= ($menuAktif == 'dosen') ? 'active' : '' ?>">
                <span><i class="bi bi-file-earmark-person-fill"></i></span>
                <p>Dosen</p>
            <a href="data_superadmin.php" class="list-menu <?= ($menuAktif == 'superadmin') ? 'active' : '' ?>">
                <span><i class="bi bi-file-earmark-person-fill"></i></span>
                <p>Superadmin</p>
            </a>
            <a href="krs.php" class="list-menu <?= ($menuAktif == 'data_krs') ? 'active' : '' ?>">
                <span><i class="bi bi-file-earmark-plus-fill"></i></span>
                <p>KRS</p>
            </a>
            <?php } ?>
        </div>
    </div>
    <div class="bottom">
        <div class="d-flex">
            <a href="<?= $user['role'] == 'mhs' ? 'logout.php' : '../logout.php'; ?>" class="logout" onclick="return confirm('Yakin untuk logout?')">
                <p>Logout</p>
            </a>
        </div>
        <div class="user">
            <span><i class="bi bi-person-fill"></i></span>
            <div class="user-item">
                <p>
                    <?php
                        if ($user['role'] == 'superadmin') {
                            echo 'Superadmin';
                        } else if ($user['role'] == 'mhs') {
                            echo 'Mahasiswa';
                        }
                    ?>
                </p>
                <p><?= $user['nim'] ?></p>
            </div>
        </div>
    </div>
</div>

