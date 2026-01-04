<?php
include 'koneksi.php';

/* AMBIL DATA LAPANGAN */
$lapangan = mysqli_query($koneksi,"SELECT * FROM lapangan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Booking Lapangan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
  <div class="container">
    <a class="navbar-brand" href="index.php">Booking Lapangan</a>

    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <?php if(isset($_SESSION['user'])){ ?>
          <li class="nav-item">
            <a class="nav-link" href="riwayat.php">Riwayat</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="auth/logout.php">Logout</a>
          </li>
        <?php } else { ?>
          <li class="nav-item">
            <a class="nav-link" href="auth/login.php">Login</a>
          </li>
        <?php } ?>
      </ul>
    </div>
  </div>
</nav>

<!-- CONTENT -->
<div class="container mt-4">
  <h4 class="mb-3">Daftar Lapangan</h4>

  <div class="row">
    <?php while($l = mysqli_fetch_array($lapangan)){ ?>
      <div class="col-md-4 mb-4">
        <div class="card shadow h-100">

          <img src="assets/img/<?= $l['foto']; ?>" 
               class="card-img-top" 
               style="height:200px; object-fit:cover">

          <div class="card-body">
            <h5><?= $l['nama']; ?></h5>
            <p><?= $l['deskripsi']; ?></p>
            <p><strong>Rp <?= number_format($l['harga']); ?> / jam</strong></p>

            <a href="booking.php?id=<?= $l['id']; ?>" 
               class="btn btn-success w-100">
              Booking
            </a>
          </div>

        </div>
      </div>
    <?php } ?>
  </div>

  <?php if(mysqli_num_rows($lapangan) == 0){ ?>
    <div class="alert alert-warning">
      Belum ada lapangan ditambahkan
    </div>
  <?php } ?>

</div>

</body>
</html>
