<?php
header("Content-Type: application/json");

$nim = $_GET['nim'];

// Tambahkan :8001 di semua baris URL ini
$kkn = json_decode(@file_get_contents("http://localhost:8001/skripsi-system/api/cek-kkn.php?nim=$nim"), true);

$keuangan = json_decode(@file_get_contents("http://localhost:8001/skripsi-system/api/cek-keuangan.php?nim=$nim"), true);

$bahasa = json_decode(@file_get_contents("http://localhost:8001/skripsi-system/api/cek-bahasa.php?nim=$nim"), true);

$bqpi = json_decode(@file_get_contents("http://localhost:8001/skripsi-system/api/cek-bqpi.php?nim=$nim"), true);

$siakad = json_decode(@file_get_contents("http://localhost:8001/skripsi-system/api/cek-siakad.php?nim=$nim"), true);

$status = "Tidak Memenuhi";

if (
    $kkn['status_kkn'] == 'Lulus' &&
    $keuangan['status_keuangan'] == 'Lunas' &&
    $bahasa['status_bahasa'] == 'Lulus' &&
    $bqpi['status_bqpi'] == 'Lulus'
) {
    $status = "Memenuhi Syarat";
}

$result = [
    "nim" => $nim,
    "nama" => $siakad['nama'],
    "prodi" => $siakad['prodi'],
    "status_skripsi" => $status,
    "detail" => [
        "kkn" => $kkn['status_kkn'],
        "keuangan" => $keuangan['status_keuangan'],
        "bahasa" => $bahasa['status_bahasa'],
        "bqpi" => $bqpi['status_bqpi']
    ]
];

echo json_encode($result, JSON_PRETTY_PRINT);