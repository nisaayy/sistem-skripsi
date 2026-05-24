<?php

header("Content-Type: application/json");

$nim = $_GET['nim'];

$data = [
    "nim" => $nim,
    "status_keuangan" => "Lunas"
];

echo json_encode($data);