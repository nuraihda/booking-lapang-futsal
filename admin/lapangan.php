<?php
include '../koneksi.php';

if(!isset($_SESSION['user']) || $_SESSION['role']!='admin'){
  header("Location:../auth/login.php");
  exit;
}

/* SIMPAN LAPANGAN */
if(isset($_POST['simpan'])){
  $nama = $_POST['nama'];
  $harga = $_POST['harga'];
  $desk = $_POST['deskripsi'];

  $foto = $_FILES['foto']['name'];
  $tmp  = $_FILES['foto']['tmp_name'];

  move_uploaded_file($tmp,"../assets/img/".$foto);

  mysqli_query($koneksi,"
    INSERT INTO lapangan (nama,harga,deskripsi,foto)
    VALUES ('$nama','$harga','$desk','$foto')
  ");

  header("Location: dashboard.php");
  exit;
}

/* HAPUS LAPANGAN */
if(isset($_GET['hapus'])){
  $id = $_GET['hapus'];

  mysqli_query($koneksi,"DELETE FROM lapangan WHERE id='$id'");
  header("Location: lapangan.php");
  exit;
}

$data = mysqli_query($koneksi,"SELECT * FROM lapangan");
?>

<!DOCTYPE html>
<html>
<head>
<title>Lapangan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

<div class="card shadow mb-4">
  <div class="card-header bg-success text-white">Input Lapangan</div>
  <div class="card-body">
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-2">
        <label>Nama Lapangan</label>
        <input type="text" name="nama" class="form-control" required>
      </div>

      <div class="mb-2">
        <label>Harga / Jam</label>
        <input type="number" name="harga" class="form-control" required>
      </div>

      <div class="mb-2">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control" required></textarea>
      </div>

      <div class="mb-2">
        <label>Foto Lapangan</label>
        <input type="file" name="foto" class="form-control" required>
      </div>

      <button name="simpan" class="btn btn-success">Simpan</button>
    </form>
  </div>
</div>

<!-- TABEL LAPANGAN -->
<div class="card shadow">
  <div class="card-header bg-dark text-white">Data Lapangan</div>
  <div class="card-body">
    <table class="table table-bordered">
      <tr>
        <th>Nama</th>
        <th>Harga</th>
        <th>Foto</th>
        <th>Aksi</th>
      </tr>

      <?php while($l=mysqli_fetch_array($data)){ ?>
      <tr>
        <td><?= $l['nama']; ?></td>
        <td><?= number_format($l['harga']); ?></td>
        <td>
          <img src="../assets/img/<?= $l['foto']; ?>" width="80">
        </td>
        <td>
          <a href="?hapus=<?= $l['id']; ?>" 
             onclick="return confirm('Hapus lapangan?')" 
             class="btn btn-danger btn-sm">
             Hapus
          </a>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>
</div>

</div>

</body>
</html>
