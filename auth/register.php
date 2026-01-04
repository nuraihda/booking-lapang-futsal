<?php
include '../koneksi.php';

if($_POST){
    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    mysqli_query($koneksi,"
        INSERT INTO users (nama,email,password,role)
        VALUES ('$nama','$email','$password','user')
    ");

    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register | Booking Lapangan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-success bg-gradient">

<div class="container d-flex justify-content-center align-items-center" style="height:100vh">
  <div class="card shadow-lg p-4" style="width:380px">
    <h3 class="text-center mb-3">Daftar Akun</h3>

    <form method="POST">
      <div class="mb-3">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <button class="btn btn-success w-100">Daftar</button>
    </form>

    <p class="text-center mt-3">
      Sudah punya akun? <a href="login.php">Login</a>
    </p>
  </div>
</div>

</body>
</html>
