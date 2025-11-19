<?php
include 'koneksi.php';
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM alumni WHERE Id_Alumni=$id");
header("location: index.php");
?>