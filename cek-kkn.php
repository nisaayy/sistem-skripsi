<?php

header("Content-Type: application/json");

$nim = $_GET['nim'];

$data = [
    "nim" => $nim,
    "status_kkn" => "Lulus"
];

echo json_encode($data);