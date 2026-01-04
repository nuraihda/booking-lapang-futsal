<?php
include '../koneksi.php';

$nama = $_POST['nama'];
$desk = $_POST['deskripsi'];
$harga = $_POST['harga'];

$foto = $_FILES['foto']['name'];
$tmp  = $_FILES['foto']['tmp_name'];

move_uploaded_file($tmp,"../assets/img/".$foto);

mysqli_query($koneksi,"
  INSERT INTO lapangan (nama,deskripsi,harga,foto)
  VALUES ('$nama','$desk','$harga','$foto')
");

header("Location: dashboard.php");
