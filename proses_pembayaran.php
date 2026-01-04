<?php
include 'koneksi.php';

$booking_id = $_POST['booking_id'];
$metode     = $_POST['metode'];

// Upload bukti
$bukti = $_FILES['bukti']['name'];
$tmp   = $_FILES['bukti']['tmp_name'];

move_uploaded_file($tmp, "assets/bukti/".$bukti);

// Simpan pembayaran
mysqli_query($koneksi,"
    INSERT INTO pembayaran (booking_id, metode, bukti, status)
    VALUES ('$booking_id','$metode','$bukti','Selesai')
");

// Update status booking
mysqli_query($koneksi,"
    UPDATE booking SET status='Dibayar' WHERE id='$booking_id'
");

// Notifikasi + redirect ke index
echo "<script>
    alert('Pembayaran berhasil!');
    window.location='index.php';
</script>";
