<?php
session_start();
include "koneksi.php";

$error = '';
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $queryCheck = $koneksi->query("SELECT*FROM users WHERE nim = '$username' AND password = '$password'");
    if($queryCheck->num_rows>0){
        $user = $queryCheck->fetch_assoc();
        $_SESSION['user'] = $user;
        if($_SESSION['user']['role'] == 'mhs'){
            header('location: index.php');
        } else if ($_SESSION['user']['role'] == 'superadmin'){
            header('location: superadmin/prodi.php');
        }
    } else {
        $error = 'Username atau password salah !';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
    <link rel="stylesheet" href="asset/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="asset/css/login.css">
</head>
<body>
    <div class="container">
        <form action="" method="post">
            <h1 class="mb-3 fw-bold" style="color: #62109F;">Log In</h1>
            <div>
                <label>Username</label><br>
                <input type="text" name="username" class="w-100 py-1 px-2"><br>
            </div>
            <div class="input-pw">
                <label>Password</label><br>
                <input type="password" name="password" id="pass" class="w-100 py-1 px-2"><br>
                <p onclick="pass()"><i class="bi bi-eye"></i></p>
            </div>
            <?php if($error) echo "<span style='color: red; font-size: 14px;'>$error</span>"; ?>
            <button type="submit" name="login" class="mt-4 fw-bold">Masuk</button>
    </form>

    </div>

    <script src="asset/js/login.js"></script>
    <script src="asset/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>