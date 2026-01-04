<?php
include 'koneksi.php';

$nama = $_FILES['bukti']['name'];
move_uploaded_file($_FILES['bukti']['tmp_name'], "assets/bukti/".$nama);

$booking = mysqli_fetch_array(mysqli_query($koneksi,"SELECT id,total FROM booking ORDER BY id DESC LIMIT 1"));
$total_bayar = $booking['total'] + $_POST['kode'];

mysqli_query($koneksi,"INSERT INTO pembayaran VALUES(
'', '$booking[id]', '$_POST[metode]', '$_POST[kode]', '$total_bayar', 'Berhasil', '$nama'
)");

echo "Pembayaran berhasil!";
