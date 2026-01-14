<?php
$koneksi = mysqli_connect('localhost', 'root', '', 'db_krs_app');

if($koneksi){
    // echo "koneksi berhasil";
} else {
    echo "koneksi gagal";
}
?>