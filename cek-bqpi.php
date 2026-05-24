<?php

header("Content-Type: application/json");

$nim = $_GET['nim'];

$data = [
    "nim" => $nim,
    "status_bqpi" => "Lulus"
];

echo json_encode($data);