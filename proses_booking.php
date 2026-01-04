<?php
include 'koneksi.php';

$user     = $_SESSION['user'];
$lapangan = $_POST['lapangan_id'];
$tanggal  = $_POST['tanggal'];
$jam      = $_POST['jam'];
$durasi   = $_POST['durasi'];

/* CEK BENTROK JADWAL */
$cek = mysqli_num_rows(mysqli_query($koneksi,"
  SELECT * FROM booking 
  WHERE lapangan_id='$lapangan' 
  AND tanggal='$tanggal' 
  AND jam='$jam'
"));

if($cek > 0){
  echo "<script>
    alert('Jadwal sudah dibooking, silakan pilih jam lain');
    history.back();
  </script>";
  exit;
}

/* HITUNG TOTAL HARGA */
$harga = mysqli_fetch_array(mysqli_query($koneksi,"
  SELECT harga FROM lapangan WHERE id='$lapangan'
"))['harga'];

$total = $harga * $durasi;

/* SIMPAN BOOKING */
mysqli_query($koneksi,"
  INSERT INTO booking 
  (user_id,lapangan_id,tanggal,jam,durasi,total,status)
  VALUES 
  ('$user','$lapangan','$tanggal','$jam','$durasi','$total','Pending')
");

/* LANJUT KE PEMBAYARAN */
header("Location:pembayaran.php");
