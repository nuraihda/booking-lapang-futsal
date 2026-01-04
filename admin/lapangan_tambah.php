<?php
include '../koneksi.php';

if(!isset($_SESSION['user']) || $_SESSION['role']!='admin'){
  header("Location:../auth/login.php");
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Input Lapangan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
  <div class="card shadow">
    <div class="card-header bg-success text-white">
      Input Lapangan
    </div>
    <div class="card-body">

      <form method="POST" action="lapangan_simpan.php" enctype="multipart/form-data">

        <div class="mb-3">
          <label>Nama Lapangan</label>
          <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Harga / Jam</label>
          <input type="number" name="harga" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Deskripsi</label>
          <textarea name="deskripsi" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
          <label>Foto Lapangan</label>
          <input type="file" name="foto" class="form-control" required>
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="dashboard.php" class="btn btn-secondary">Kembali</a>

      </form>

    </div>
  </div>
</div>

</body>
</html>
