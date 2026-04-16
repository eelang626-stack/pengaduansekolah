<?php
session_start();
include "../config/koneksi.php";

$id=$_GET['id'];

mysqli_query($conn,"
UPDATE aspirasi SET status='Diproses'
WHERE id_aspirasi='$id'
");

header("location:data_aspirasi.php");
?>

