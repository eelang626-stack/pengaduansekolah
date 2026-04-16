<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['admin'])){
header("location:../auth/login.php");
exit();
}
?>

<h2>Dashboard Admin</h2>

<a href="data_aspirasi.php">Data Aspirasi</a> |
<a href="../auth/logout.php">Logout</a>