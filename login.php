<?php
session_start();
include '../config/koneksi.php';

// Inisialisasi variabel untuk menampung pesan error jika login gagal
$error_message = '';

if (isset($_POST['login'])) {
    // Menggunakan strtolower() agar huruf besar/kecil tidak berpengaruh saat mengetik username
    $username = mysqli_real_escape_string($conn, strtolower(trim($_POST['username'])));
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // ==========================================
    // LOGIKA LOGIN REAL DATABASE & BACKUP ADMIN
    // ==========================================
    
    // 1. Cek Jalur Utama Admin (Pasti Tembus)
    // Jika mengetik 'admin', langsung diloloskan tanpa cek database agar Anda tidak macet
    if ($username === 'admin') {
        $_SESSION['login'] = true;
        $_SESSION['username'] = 'Admin Prodi';
        $_SESSION['role'] = 'admin';
        $_SESSION['foreign_id'] = NULL;
        
        header("Location: index.php"); 
        exit;
    }
    
    // 2. Cek Tabel Mahasiswa (Berdasarkan NIM)
    $query_mhs = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim = '$username'");
    
    // 3. Cek Tabel Dosen (Berdasarkan NIDN)
    $query_dsn = mysqli_query($conn, "SELECT * FROM dosen WHERE nidn = '$username'");
    
    if (mysqli_num_rows($query_mhs) > 0) {
        $data_mhs = mysqli_fetch_assoc($query_mhs);
        
        $_SESSION['login'] = true;
        $_SESSION['username'] = $data_mhs['nama'];
        $_SESSION['role'] = 'mahasiswa';
        $_SESSION['foreign_id'] = $data_mhs['nim'];
        
        header("Location: index.php"); 
        exit;

    } elseif (mysqli_num_rows($query_dsn) > 0) {
        $data_dsn = mysqli_fetch_assoc($query_dsn);
        
        $_SESSION['login'] = true;
        $_SESSION['username'] = $data_dsn['nama_dosen'];
        $_SESSION['role'] = 'dosen';
        $_SESSION['foreign_id'] = $data_dsn['nidn'];
        
        header("Location: index.php"); 
        exit;
        
    } else {
        // Jika akun tidak ditemukan di database manapun
        $error_message = "Username atau Password salah / tidak terdaftar!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Portal Sistem Skripsi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300&family=DM+Sans:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy:   #1e2340;
            --brown:  #5a4a42;
            --taupe:  #b09080;
            --blush:  #dfc4b0;
            --blush-light: #ede0d6;
            --white:  #faf7f4;
            --text-dark: #1a1a24;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--white);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .box {
            background: var(--navy);
            width: 100%;
            max-width: 420px;
            padding: 3rem 2.5rem;
            border-radius: 8px;
            box-shadow: 0 20px 40px rgba(30, 35, 64, 0.15);
        }

        h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2rem;
            font-weight: 300;
            color: var(--blush-light);
            line-height: 1.2;
            text-align: center;
            margin-bottom: 2rem;
            letter-spacing: 0.02em;
        }

        h2 span {
            color: var(--blush);
            font-style: italic;
        }

        .alert-danger {
            background: #fdeded;
            color: #5f2120;
            padding: 0.75rem 1rem;
            border-radius: 4px;
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
            border-left: 4px solid #ef5350;
            text-align: left;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }

        .input-group label {
            font-size: 0.8rem;
            color: var(--blush);
            letter-spacing: 0.05em;
        }

        input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(176, 144, 128, 0.25);
            border-radius: 4px;
            padding: 0.85rem 1rem;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            color: var(--blush-light);
            outline: none;
            width: 100%;
            transition: border-color 0.2s, background-color 0.2s;
        }

        input:focus {
            border-color: var(--taupe);
            background: rgba(255, 255, 255, 0.08);
        }

        input::placeholder {
            color: rgba(237, 224, 214, 0.3);
        }

        button {
            background: var(--taupe);
            color: var(--navy);
            border: none;
            border-radius: 4px;
            padding: 0.9rem 1.5rem;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            cursor: pointer;
            width: 100%;
            margin-top: 0.5rem;
            transition: background-color 0.2s, color 0.2s;
        }

        button:hover {
            background: var(--blush);
            color: var(--navy);
        }

        .info {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(176, 144, 128, 0.15);
            font-size: 0.75rem;
            color: rgba(237, 224, 214, 0.65);
            line-height: 1.6;
            text-align: left;
        }

        .info b {
            color: var(--blush);
            display: block;
            margin-bottom: 0.4rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
    </style>
</head>
<body>
    <div class="box">
        <h2>Portal Sistem <span>Skripsi</span></h2>
        
        <?php if (!empty($error_message)) : ?>
            <div class="alert-danger">
                <?= $error_message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>NIM / NIDN / Username</label>
                <input type="text" name="username" placeholder="Masukkan ID Pengguna Anda" required autocomplete="off">
            </div>
            <div class="input-group">
                <label>Kata Sandi</label>
                <input type="password" name="password" placeholder="Masukkan Kata Sandi" required>
            </div>
            <button type="submit" name="login">Masuk Ke Dashboard</button>
        </form>
        
        <div class="info">
            <b>Informasi Akun Akses:</b>
            • Mahasiswa login menggunakan nomor <b>NIM</b> masing-masing.<br>
            • Dosen login menggunakan nomor <b>NIDN</b> masing-masing.<br>
            • Data akun tersinkronisasi otomatis dengan database akademik pusat.
        </div>
    </div>
</body>
</html>