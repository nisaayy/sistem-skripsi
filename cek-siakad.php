<?php

include '../config/koneksi.php';

header("Content-Type: application/json");

$nim = $_GET['nim'];

$query = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim='$nim'");

$data = mysqli_fetch_assoc($query);

echo json_encode($data);

?>