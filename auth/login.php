<?php
include '../koneksi.php';

if(isset($_POST['login'])){
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi,"
        SELECT * FROM users 
        WHERE email='$email' AND password='$password'
    ");

    $data = mysqli_fetch_array($query);

    if($data){
        $_SESSION['user'] = $data['id'];
        $_SESSION['role'] = $data['role'];

        // Redirect sesuai role
        if($data['role'] == 'admin'){
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: ../index.php");
        }
        exit;
    } else {
        $error = "Email atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login | Booking Lapangan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-success bg-gradient">

<div class="container d-flex justify-content-center align-items-center" style="height:100vh">
  <div class="card shadow-lg p-4" style="width:360px">
    
    <h3 class="text-center mb-3">Login</h3>

    <?php if(isset($error)){ ?>
      <div class="alert alert-danger"><?= $error; ?></div>
    <?php } ?>

    <form method="POST">
      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <button name="login" class="btn btn-success w-100">
        Masuk
      </button>
    </form>

    <p class="text-center mt-3">
      Belum punya akun? <a href="register.php">Daftar</a>
    </p>

  </div>
</div>

</body>
</html>
