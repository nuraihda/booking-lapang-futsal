<?php
include '../koneksi.php';

$totalLapangan = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM lapangan"));
$totalBooking  = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM booking"));
$hariIni       = mysqli_num_rows(mysqli_query($koneksi,"
  SELECT * FROM booking WHERE tanggal=CURDATE()
"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<?php include '../admin/navbar.php'; ?>

<div class="container mt-4">

<div class="row">
<div class="col-md-4"><div class="card p-3">Lapangan: <?= $totalLapangan ?></div></div>
<div class="col-md-4"><div class="card p-3">Booking: <?= $totalBooking ?></div></div>
<div class="col-md-4"><div class="card p-3">Hari Ini: <?= $hariIni ?></div></div>
</div>

<canvas id="grafik" height="80"></canvas>

<script>
new Chart(document.getElementById('grafik'),{
  type:'bar',
  data:{
    labels:['Lapangan','Booking','Hari Ini'],
    datasets:[{
      data:[<?= $totalLapangan ?>,<?= $totalBooking ?>,<?= $hariIni ?>]
    }]
  }
});
</script>

<hr>
<a href="lapangan.php" class="btn btn-success mb-2">+ Tambah Lapangan</a>

<table class="table table-bordered">
<tr>
<th>Nama</th><th>Harga</th><th>Foto</th><th>Aksi</th>
</tr>

<?php
$q = mysqli_query($koneksi,"SELECT * FROM lapangan");
while($d=mysqli_fetch_array($q)){
?>
<tr>
<td><?= $d['nama'] ?></td>
<td><?= $d['harga'] ?></td>
<td><img src="../assets/img/<?= $d['foto'] ?>" width="80"></td>
<td>
<a href="hapus_lapangan.php?id=<?= $d['id'] ?>" class="btn btn-danger btn-sm">
Hapus
</a>
</td>
</tr>
<?php } ?>

</table>

</div>
</body>
</html>
