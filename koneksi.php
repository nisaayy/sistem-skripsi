<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "sistem_skripsi";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal");
}