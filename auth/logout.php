<?php
session_start();
session_destroy();

/* KEMBALI KE LOGIN */
header("Location: login.php");
exit;
?>
