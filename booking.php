<?php
include 'koneksi.php';

if(!isset($_SESSION['user'])){
  header("Location:auth/login.php");
  exit;
}

$id = $_GET['id'];
$lap = mysqli_fetch_array(mysqli_query($koneksi,"SELECT * FROM lapangan WHERE id='$id'"));
?>
<!DOCTYPE html>
<html>
<head>
<title>Booking <?= $lap['nama']; ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="card shadow">
        <div class="card-header bg-success text-white">
          Booking <?= $lap['nama']; ?>
        </div>

        <div class="card-body">
          <form method="POST" action="proses_booking.php">

            <input type="hidden" name="lapangan_id" value="<?= $lap['id']; ?>">

            <div class="mb-3">
              <label>Tanggal Main</label>
              <input type="date" name="tanggal" class="form-control" required>
            </div>

            <div class="mb-3">
              <label>Jam Main</label>
              <input type="time" name="jam" class="form-control" required>
            </div>

            <div class="mb-3">
              <label>Durasi</label>
              <select name="durasi" class="form-select">
                <option value="1">1 Jam</option>
                <option value="2">2 Jam</option>
                <option value="3">3 Jam</option>
              </select>
            </div>

            <button class="btn btn-success w-100">
              Booking Sekarang
            </button>

          </form>
        </div>

      </div>

    </div>
  </div>
</div>

</body>
</html>
