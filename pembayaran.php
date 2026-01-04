<?php
include 'koneksi.php';

if(!isset($_SESSION['user'])){
    header("Location:auth/login.php");
    exit;
}

// Ambil booking terakhir user
$booking = mysqli_fetch_array(mysqli_query($koneksi,"
    SELECT booking.*, lapangan.nama 
    FROM booking 
    JOIN lapangan ON booking.lapangan_id = lapangan.id
    WHERE booking.user_id='$_SESSION[user]'
    ORDER BY booking.id DESC LIMIT 1
"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Pembayaran</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow">
  <div class="card-header bg-success text-white">
    Pembayaran Booking
  </div>

  <div class="card-body">
    <p><b>Lapangan:</b> <?= $booking['nama']; ?></p>
    <p><b>Total Bayar:</b> Rp <?= number_format($booking['total']); ?></p>

    <hr>

    <h6>Metode Pembayaran</h6>
    <ul>
      <li>OVO / DANA / GoPay : <b>083142325703 a.n Nura</b></li>
      <li>BCA : <b>123456676 a.n Nura</b></li>
      <li>BRI : <b>123456676 a.n Nura</b></li>
    </ul>

    <hr>

    <form method="POST" action="proses_pembayaran.php" enctype="multipart/form-data">
      <input type="hidden" name="booking_id" value="<?= $booking['id']; ?>">

      <div class="mb-3">
        <label>Pilih Metode</label>
        <select name="metode" class="form-select" required>
          <option value="OVO">OVO</option>
          <option value="DANA">DANA</option>
          <option value="GoPay">GoPay</option>
          <option value="BCA">BCA</option>
          <option value="BRI">BRI</option>
        </select>
      </div>

      <div class="mb-3">
        <label>Upload Bukti Pembayaran</label>
        <input type="file" name="bukti" class="form-control" required>
      </div>

      <button class="btn btn-success w-100">
        Submit Pembayaran
      </button>
    </form>
  </div>
</div>

</div>
</div>
</div>

</body>
</html>
