CREATE DATABASE sistem_skripsi;

USE sistem_skripsi;

CREATE TABLE mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20),
    nama VARCHAR(100),
    prodi VARCHAR(100)
);

INSERT INTO mahasiswa (nim, nama, prodi)
VALUES
('221011', 'Budi', 'Informatika'),
('221012', 'Sinta', 'Sistem Informasi');