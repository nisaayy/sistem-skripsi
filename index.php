<?php
session_start();
include '../config/koneksi.php';

// 1. PROTEKSI: Jika tidak ada session login, PAKSA tendang ke halaman login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

// 2. AMBIL DATA SESSION (Pastikan variabel $role selalu terdefinisi agar tidak Undefined)
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
$user_id = isset($_SESSION['foreign_id']) ? $_SESSION['foreign_id'] : '';
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';

// Jika entah bagaimana role-nya kosong, kita beri default 'mahasiswa' atau tendang balik
if (empty($role)) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Skripsi</title>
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
            --card-bg: #ffffff;
            
            /* Status Colors */
            --bg-pending: #fff9e6;
            --text-pending: #b27b00;
            --bg-disetujui: #edf7ed;
            --text-disetujui: #1e4620;
            --bg-ditolak: #fdeded;
            --text-ditolak: #5f2120;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--white);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            line-height: 1.6;
        }

        /* ── Header Styling ── */
        .header {
            background: var(--navy);
            color: var(--white);
            padding: 2rem 3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(30, 35, 64, 0.1);
            border-bottom: 3px solid var(--taupe);
        }

        .header-brand h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2rem;
            font-weight: 300;
            letter-spacing: 0.02em;
            color: var(--blush-light);
        }

        .header-brand h2 b {
            font-weight: 600;
            color: var(--blush);
        }

        .header-brand p {
            font-size: 0.9rem;
            margin-top: 0.3rem;
            color: rgba(237, 224, 214, 0.7);
        }

        .header-brand p b {
            color: var(--white);
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .role-badge {
            background: rgba(176, 144, 128, 0.2);
            border: 1px solid var(--taupe);
            color: var(--blush);
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-weight: 700;
        }

        .btn-logout {
            color: var(--blush-light);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            transition: color 0.2s;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            background: rgba(255, 255, 255, 0.05);
        }

        .btn-logout:hover {
            color: #ff6b6b;
            background: rgba(255, 107, 107, 0.1);
        }

        /* ── Container Layout ── */
        .container {
            max-width: 1200px;
            width: 100%;
            margin: 2.5rem auto;
            padding: 0 2rem;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        /* ── Card Design ── */
        .card {
            background: var(--card-bg);
            border: 1px solid rgba(90, 74, 66, 0.08);
            border-radius: 8px;
            padding: 2.5rem;
            box-shadow: 0 4px 12px rgba(30, 35, 64, 0.02);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.75rem;
            font-weight: 500;
            color: var(--navy);
            margin-bottom: 1.5rem;
            border-bottom: 1px solid var(--blush-light);
            padding-bottom: 0.6rem;
        }

        .card h4 {
            font-size: 1rem;
            color: var(--brown);
            margin-top: 1.5rem;
            margin-bottom: 0.8rem;
            font-weight: 600;
        }

        /* ── Form Controls ── */
        form {
            margin-top: 1rem;
        }

        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--brown);
            margin-bottom: 0.4rem;
        }

        input[type="text"], input[type="date"], textarea, select {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid rgba(176, 144, 128, 0.4);
            border-radius: 4px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            color: var(--text-dark);
            background-color: var(--white);
            margin-bottom: 1.2rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus, textarea:focus, select:focus {
            border-color: var(--navy);
            box-shadow: 0 0 0 3px rgba(30, 35, 64, 0.05);
        }

        button[type="submit"] {
            background: var(--taupe);
            color: var(--navy);
            border: none;
            border-radius: 4px;
            padding: 0.75rem 1.5rem;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
        }

        button[type="submit"]:hover {
            background: var(--navy);
            color: var(--white);
        }

        /* ── Tables Styling ── */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 1rem;
            border-radius: 6px;
            overflow: hidden;
            border: 1px solid rgba(176, 144, 128, 0.25);
        }

        th, td {
            padding: 1rem 1.25rem;
            text-align: left;
            font-size: 0.9rem;
        }

        th {
            background-color: rgba(30, 35, 64, 0.03);
            color: var(--navy);
            font-weight: 600;
            border-bottom: 2px solid rgba(176, 144, 128, 0.2);
        }

        td {
            border-bottom: 1px solid rgba(176, 144, 128, 0.15);
            background-color: #fff;
            color: #333;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background-color: rgba(237, 224, 214, 0.15);
        }

        /* ── Badges System ── */
        .badge {
            display: inline-block;
            padding: 0.3rem 0.75rem;
            border-radius: 4px;
            font-weight: 500;
            font-size: 0.75rem;
            letter-spacing: 0.02em;
            text-align: center;
        }

        .Pending, .badge.Pending { background-color: var(--bg-pending); color: var(--text-pending); }
        .Disetujui, .badge.Disetujui { background-color: var(--bg-disetujui); color: var(--text-disetujui); }
        .Ditolak, .badge.Ditolak { background-color: var(--bg-ditolak); color: var(--text-ditolak); }

        /* API specific items */
        .card ul {
            list-style: none;
            margin-top: 1rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .card ul li {
            background: var(--white);
            padding: 0.75rem 1rem;
            border-radius: 4px;
            font-size: 0.85rem;
            border-left: 3px solid var(--taupe);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .alert-error {
            background: var(--bg-ditolak);
            color: var(--text-ditolak);
            padding: 1rem;
            border-radius: 4px;
            font-size: 0.9rem;
        }
        
        .text-meta {
            font-size: 0.95rem;
            color: var(--brown);
            margin-bottom: 0.5rem;
        }

        /* Mini Table Actions */
        td form {
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }
        td select, td input[type="text"] {
            margin-bottom: 0;
            padding: 0.4rem 0.6rem;
            font-size: 0.8rem;
        }

        footer {
            text-align: center;
            padding: 2rem;
            font-size: 0.8rem;
            color: rgba(90, 74, 66, 0.6);
            margin-top: auto;
        }
    </style>
</head>
<body>

<div class="header">
    <div class="header-brand">
        <h2>Sistem Manajemen <b>Skripsi</b></h2>
        <p>Selamat Datang, <b><?= htmlspecialchars($_SESSION['username']); ?></b></p>
    </div>
    <div class="header-right">
        <span class="role-badge"><?= htmlspecialchars($role); ?></span>
        <a href="logout.php" class="btn-logout" onclick="return confirm('Yakin ingin Keluar?')">➔ Logout</a>
    </div>
</div>

<div class="container">

<?php if ($role == 'mahasiswa') : 
    // Ambil data syarat dari API internal
    $url_api_siakad   = "http://localhost:8001/skripsi-system/api/cek-siakad.php?nim=$user_id";
    $url_api_skripsi  = "http://localhost:8001/skripsi-system/api/validasi-syarat.php?nim=$user_id";
    
    // Proses Pengajuan Judul
    if (isset($_POST['aju_judul'])) {
        $judul = mysqli_real_escape_string($conn, $_POST['judul']);
        $abstrak = mysqli_real_escape_string($conn, $_POST['abstrak']);
        $dosen = $_POST['pembimbing'];
        mysqli_query($conn, "INSERT INTO pengajuan_judul (nim, judul, abstrak, pembimbing_nidn) VALUES ('$user_id', '$judul', '$abstrak', '$dosen')");
        echo "<script>alert('Judul Berhasil Diajukan!'); window.location='index.php';</script>";
    }

    // Proses Isu Logbook
    if (isset($_POST['tambah_logbook'])) {
        $tgl = $_POST['tanggal'];
        $bab = mysqli_real_escape_string($conn, $_POST['bab']);
        $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
        mysqli_query($conn, "INSERT INTO logbook (nim, tanggal, bab_pembahasan, catatan_bimbingan) VALUES ('$user_id', '$tgl', '$bab', '$catatan')");
        echo "<script>alert('Logbook berhasil ditambahkan!'); window.location='index.php';</script>";
    }
?>
    <div class="card">
        <h3>1. Status Kelayakan Akademik & Keuangan (Dari API)</h3>
        <?php if (isset($api_data) && $api_data) : ?>
            <p class="text-meta"><strong>Nama:</strong> <?= htmlspecialchars($api_data['nama']) ?> &nbsp;|&nbsp; <strong>Prodi:</strong> <?= htmlspecialchars($api_data['prodi']) ?></p>
            <p class="text-meta"><strong>Status Skripsi:</strong> <span class="badge <?= ($api_data['status_skripsi'] == 'Memenuhi Syarat') ? 'Disetujui' : 'Ditolak' ?>"><?= htmlspecialchars($api_data['status_skripsi']) ?></span></p>
            <ul>
                <li><span>KKN</span> <strong><?= htmlspecialchars($api_data['detail']['kkn']) ?></strong></li>
                <li><span>Keuangan</span> <strong><?= htmlspecialchars($api_data['detail']['keuangan']) ?></strong></li>
                <li><span>Bahasa</span> <strong><?= htmlspecialchars($api_data['detail']['bahasa']) ?></strong></li>
                <li><span>BQPI</span> <strong><?= htmlspecialchars($api_data['detail']['bqpi']) ?></strong></li>
            </ul>
        <?php else: ?>
            <p class="alert-error">Gagal memuat validasi otomatis dari API. Pastikan server lokal Anda aktif.</p>
        <?php endif; ?>
    </div>

    <div class="card">
        <h3>2. Pengajuan Judul Skripsi</h3>
        <?php 
        $cek_judul = mysqli_query($conn, "SELECT p.*, d.nama_dosen FROM pengajuan_judul p JOIN dosen d ON p.pembimbing_nidn=d.nidn WHERE p.nim='$user_id'");
        if (mysqli_num_rows($cek_judul) > 0) {
            $data_jdl = mysqli_fetch_assoc($cek_judul);
            echo "<p class='text-meta'><b>Judul:</b> " . htmlspecialchars($data_jdl['judul']) . "</p>";
            echo "<p class='text-meta'><b>Dosen Pembimbing:</b> " . htmlspecialchars($data_jdl['nama_dosen']) . "</p>";
            echo "<p class='text-meta'><b>Status Judul:</b> <span class='badge " . htmlspecialchars($data_jdl['status']) . "'>" . htmlspecialchars($data_jdl['status']) . "</span></p>";
            if(!empty($data_jdl['catatan'])) echo "<p style='margin-top:10px; color:var(--text-ditolak); background:var(--bg-ditolak); padding: 0.5rem 1rem; border-radius:4px;'><b>Catatan Dosen:</b> " . htmlspecialchars($data_jdl['catatan']) . "</p>";
        } else { ?>
            <form method="POST">
                <label>Judul yang Diajukan:</label>
                <input type="text" name="judul" required>
                
                <label>Abstrak/Deskripsi Riset:</label>
                <textarea name="abstrak" required></textarea>
                
                <label>Pilih Calon Dosen Pembimbing:</label>
                <select name="pembimbing" required>
                    <option value="">-- Pilih Dosen --</option>
                    <?php 
                    $dsn = mysqli_query($conn, "SELECT * FROM dosen");
                    while($d = mysqli_fetch_assoc($dsn)) echo "<option value='".htmlspecialchars($d['nidn'])."'>".htmlspecialchars($d['nama_dosen'])."</option>";
                    ?>
                </select>
                <br>
                <button type="submit" name="aju_judul">Kirim Pengajuan Judul</button>
            </form>
        <?php } ?>
    </div>

    <div class="card">
        <h3>3. Logbook Bimbingan Elektronik</h3>
        <form method="POST" style="background: var(--white); padding: 1.5rem; border: 1px dashed var(--taupe); border-radius: 6px; margin-bottom: 2rem;">
            <h4 style="margin-top:0; margin-bottom:1rem;">Isi Kegiatan Bimbingan Baru:</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div>
                    <label>Tanggal:</label>
                    <input type="date" name="tanggal" required>
                </div>
                <div>
                    <label>Bab:</label>
                    <input type="text" name="bab" placeholder="Misal: Bab I / Bab II" required>
                </div>
            </div>
            <label>Catatan Progress:</label>
            <textarea name="catatan" style="height:80px;" required></textarea>
            <button type="submit" name="tambah_logbook">Simpan Logbook</button>
        </form>

        <h4>Riwayat Bimbingan Anda:</h4>
        <table>
            <thead>
                <tr><th>No</th><th>Tanggal</th><th>Bab Bahasan</th><th>Catatan Anda</th><th>Feedback / Catatan Dosen</th><th>Status Verifikasi</th></tr>
            </thead>
            <tbody>
                <?php 
                $no=1; $logs = mysqli_query($conn, "SELECT * FROM logbook WHERE nim='$user_id' ORDER BY tanggal DESC");
                while($l = mysqli_fetch_assoc($logs)){ ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($l['tanggal']); ?></td>
                        <td><?= htmlspecialchars($l['bab_pembahasan']); ?></td>
                        <td><?= htmlspecialchars($l['catatan_bimbingan']); ?></td>
                        <td><?= !empty($l['catatan_dosen']) ? htmlspecialchars($l['catatan_dosen']) : '<i>Belum ada feedback</i>'; ?></td>
                        <td><span class="badge <?= ($l['status_verifikasi']=='Terverifikasi')?'Disetujui':'Pending' ?>"><?= htmlspecialchars($l['status_verifikasi']); ?></span></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

<?php elseif ($role == 'dosen') : 
    // Aksi Persetujuan Judul
    if (isset($_POST['proses_judul'])) {
        $id_jdl = $_POST['id_pengajuan'];
        $status_baru = $_POST['status_aksi'];
        $catatan_dosen = mysqli_real_escape_string($conn, $_POST['catatan_dosen']);
        mysqli_query($conn, "UPDATE pengajuan_judul SET status='$status_baru', catatan='$catatan_dosen' WHERE id='$id_jdl'");
        echo "<script>alert('Aksi Judul Berhasil Disimpan!'); window.location='index.php';</script>";
    }

    // PERBAIKAN LOGIC: Proses Verifikasi Logbook Berbasis Form POST (Dosen memberikan catatan feedback)
    if (isset($_POST['verifikasi_logbook'])) {
        $id_log = $_POST['id_logbook'];
        $feedback = mysqli_real_escape_string($conn, $_POST['feedback_dosen']);
        
        // Update status menjadi Terverifikasi sekaligus memasukkan catatan dosen ke database
        mysqli_query($conn, "UPDATE logbook SET status_verifikasi='Terverifikasi', catatan_dosen='$feedback' WHERE id='$id_log'");
        echo "<script>alert('Logbook Berhasil Diverifikasi dengan Feedback!'); window.location='index.php';</script>";
    }
?>
    <div class="card">
        <h3>Daftar Pengajuan Judul Mahasiswa (Butuh Persetujuan Anda)</h3>
        <table>
            <thead>
                <tr><th>Mahasiswa</th><th>Judul Riset</th><th>Abstrak</th><th>Status Saat Ini</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php 
                $mhs_jdl = mysqli_query($conn, "SELECT p.*, m.nama FROM pengajuan_judul p JOIN mahasiswa m ON p.nim=m.nim WHERE p.pembimbing_nidn='$user_id'");
                while($mj = mysqli_fetch_assoc($mhs_jdl)){ ?>
                    <tr>
                        <td><b><?= htmlspecialchars($mj['nama']); ?></b><br><small style="color:var(--brown)">NIM: <?= htmlspecialchars($mj['nim']); ?></small></td>
                        <td><?= htmlspecialchars($mj['judul']); ?></td>
                        <td><small><?= htmlspecialchars($mj['abstrak']); ?></small></td>
                        <td><span class="badge <?= htmlspecialchars($mj['status']); ?>"><?= htmlspecialchars($mj['status']); ?></span></td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="id_pengajuan" value="<?= htmlspecialchars($mj['id']); ?>">
                                <select name="status_aksi" required>
                                    <option value="Disetujui">Setujui</option>
                                    <option value="Ditolak">Tolak</option>
                                </select>
                                <input type="text" name="catatan_dosen" placeholder="Catatan/Revisi">
                                <button type="submit" name="proses_judul" style="margin-top:5px; padding: 0.4rem 0.8rem; font-size:0.75rem;">Simpan</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <div class="card">
        <h3>Logbook Kegiatan Bimbingan Mahasiswa</h3>
        <table>
            <thead>
                <tr><th>Mahasiswa</th><th>Tanggal</th><th>Bab</th><th>Catatan Kendala</th><th>Feedback Anda</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php 
                $mhs_log = mysqli_query($conn, "SELECT l.*, m.nama FROM logbook l JOIN mahasiswa m ON l.nim=m.nim JOIN pengajuan_judul p ON m.nim=p.nim WHERE p.pembimbing_nidn='$user_id' ORDER BY l.status_verifikasi ASC, l.tanggal DESC");
                while($ml = mysqli_fetch_assoc($mhs_log)){ ?>
                    <tr>
                        <td><b><?= htmlspecialchars($ml['nama']); ?></b></td>
                        <td><?= htmlspecialchars($ml['tanggal']); ?></td>
                        <td><span class="badge Pending"><?= htmlspecialchars($ml['bab_pembahasan']); ?></span></td>
                        <td><?= htmlspecialchars($ml['catatan_bimbingan']); ?></td>
                        
                        <td colspan="2">
                            <?php if($ml['status_verifikasi'] != 'Terverifikasi') { ?>
                                <form method="POST" style="display: flex; gap: 0.5rem; align-items: center; width: 100%;">
                                    <input type="hidden" name="id_logbook" value="<?= htmlspecialchars($ml['id']); ?>">
                                    <input type="text" name="feedback_dosen" placeholder="Beri catatan / revisi bimbingan..." required style="margin-bottom:0; flex: 1;">
                                    <button type="submit" name="verifikasi_logbook" style="padding: 0.5rem 1rem; font-size: 0.8rem; white-space: nowrap; background: var(--navy); color: white;">✓ Verifikasi</button>
                                </form>
                            <?php } else { ?>
                                <div style="display: flex; justify-content: space-between; width: 100%; align-items: center;">
                                    <span style="font-size: 0.85rem; color: var(--brown);">
                                        <b>Catatan:</b> <?= htmlspecialchars($ml['catatan_dosen']); ?>
                                    </span>
                                    <span class="badge Disetujui">Terverifikasi</span>
                                </div>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

<?php elseif ($role == 'admin') : ?>
    <div class="card" style="border-left: 4px solid var(--taupe);">
        <h3>Panel Monitoring Administrasi Program Studi</h3>
        <p class="text-meta" style="margin-bottom: 1.5rem;">Admin memegang kendali penuh monitoring kelulusan judul total seluruh mahasiswa.</p>
        
        <h4>Semua Pengajuan Judul di Sistem:</h4>
        <table>
            <thead>
                <tr><th>NIM</th><th>Nama Mahasiswa</th><th>Judul Skripsi</th><th>Dosen Pembimbing</th><th>Status Akhir</th></tr>
            </thead>
            <tbody>
                <?php 
                $all = mysqli_query($conn, "SELECT p.*, m.nama, d.nama_dosen FROM pengajuan_judul p JOIN mahasiswa m ON p.nim=m.nim JOIN dosen d ON p.pembimbing_nidn=d.nidn");
                while($a = mysqli_fetch_assoc($all)){ ?>
                    <tr>
                        <td><?= htmlspecialchars($a['nim']); ?></td>
                        <td><b><?= htmlspecialchars($a['nama']); ?></b></td>
                        <td><?= htmlspecialchars($a['judul']); ?></td>
                        <td><?= htmlspecialchars($a['nama_dosen']); ?></td>
                        <td><span class="badge <?= htmlspecialchars($a['status']); ?>"><?= htmlspecialchars($a['status']); ?></span></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

</div>

<footer>Sistem Informasi Skripsi &mdash; Portal Akademik</footer>

</body>
</html>