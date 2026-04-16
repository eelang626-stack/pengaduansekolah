<?php
// ========== KONEKSI DATABASE ==========
$host = "localhost";
$user = "root";
$pass = "";
$db = "db_pengaduan";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// ========== CEK DAN TAMBAH DATA KATEGORI ==========
$cek_kategori = mysqli_query($conn, "SELECT COUNT(*) as total FROM kategori");
$jumlah_kategori = mysqli_fetch_assoc($cek_kategori);

if ($jumlah_kategori['total'] < 6) {
    mysqli_query($conn, "TRUNCATE TABLE kategori");
    mysqli_query($conn, "INSERT INTO kategori (nama_kategori) VALUES 
        ('🏫 Kelas'),
        ('🚽 Toilet'),
        ('🔬 Laboratorium'),
        ('🏟️ Fasilitas Umum'),
        ('💻 Komputer & Jaringan'),
        ('📚 Perpustakaan'),
        ('🏃 Lapangan Olahraga'),
        ('🚰 Air & Sanitasi'),
        ('💡 Listrik & Lampu'),
        ('🪑 Mebel & Perlengkapan')");
}

// ========== CEK DAN TAMBAH DATA SISWA BARU ==========
$cek_siswa = mysqli_query($conn, "SELECT COUNT(*) as total FROM siswa");
$jumlah_siswa = mysqli_fetch_assoc($cek_siswa);

if ($jumlah_siswa['total'] < 5) {
    mysqli_query($conn, "INSERT IGNORE INTO siswa VALUES ('12345', 'Budi Santoso', 'XII RPL', '123')");
    mysqli_query($conn, "INSERT IGNORE INTO siswa VALUES ('12346', 'Andi Pratama', 'XII RPL', '123')");
    mysqli_query($conn, "INSERT IGNORE INTO siswa VALUES ('12347', 'Citra Dewi', 'XII RPL', '123')");
    mysqli_query($conn, "INSERT IGNORE INTO siswa VALUES ('12348', 'Dodi Saputra', 'XII RPL', '123')");
    mysqli_query($conn, "INSERT IGNORE INTO siswa VALUES ('12349', 'Eka Cahaya', 'XII RPL', '123')");
}

// ========== PERBAIKI STRUKTUR TABEL SECARA OTOMATIS ==========
$cek_tabel = mysqli_query($conn, "SHOW TABLES LIKE 'aspirasi'");
if (mysqli_num_rows($cek_tabel) == 0) {
    mysqli_query($conn, "CREATE TABLE aspirasi (
        id_aspirasi INT AUTO_INCREMENT PRIMARY KEY,
        nis VARCHAR(10),
        id_kategori INT,
        lokasi VARCHAR(100),
        keterangan TEXT,
        status ENUM('Menunggu', 'Diproses', 'Selesai') DEFAULT 'Menunggu',
        feedback TEXT,
        tanggal DATE
    )");
}

$cek = mysqli_query($conn, "SHOW COLUMNS FROM aspirasi LIKE 'lokasi'");
if (mysqli_num_rows($cek) == 0) {
    mysqli_query($conn, "ALTER TABLE aspirasi ADD COLUMN lokasi VARCHAR(100) AFTER id_kategori");
}
$cek = mysqli_query($conn, "SHOW COLUMNS FROM aspirasi LIKE 'keterangan'");
if (mysqli_num_rows($cek) == 0) {
    mysqli_query($conn, "ALTER TABLE aspirasi ADD COLUMN keterangan TEXT AFTER lokasi");
}
$cek = mysqli_query($conn, "SHOW COLUMNS FROM aspirasi LIKE 'feedback'");
if (mysqli_num_rows($cek) == 0) {
    mysqli_query($conn, "ALTER TABLE aspirasi ADD COLUMN feedback TEXT AFTER status");
}
$cek = mysqli_query($conn, "SHOW COLUMNS FROM aspirasi LIKE 'tanggal'");
if (mysqli_num_rows($cek) == 0) {
    mysqli_query($conn, "ALTER TABLE aspirasi ADD COLUMN tanggal DATE AFTER feedback");
}

// ========== SESSION START ==========
session_start();

// ========== CEK LOGIN ==========
if (!isset($_SESSION['admin']) && !isset($_SESSION['siswa'])) {
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);
        $level = $_POST['level'];
        
        if ($level == 'admin') {
            $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
            if (mysqli_num_rows($query) > 0) {
                $_SESSION['admin'] = $username;
                $_SESSION['user_level'] = 'admin';
                header("location: index.php");
                exit();
            }
        } else {
            $query = mysqli_query($conn, "SELECT * FROM siswa WHERE nis='$username' AND password='$password'");
            if (mysqli_num_rows($query) > 0) {
                $data = mysqli_fetch_array($query);
                $_SESSION['siswa'] = $username;
                $_SESSION['nama_siswa'] = $data['nama'];
                $_SESSION['user_level'] = 'siswa';
                header("location: index.php");
                exit();
            }
        }
        $error = "Login anda bukan! Username/Password salah!";
    }
    
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login - Sistem Pengaduan Sekolah</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #89CFF0 0%, #5BC0DB 100%);
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px;
            }
            .login-container {
                max-width: 400px;
                width: 100%;
                background: rgba(255,255,255,0.95);
                backdrop-filter: blur(10px);
                padding: 40px;
                border-radius: 20px;
                box-shadow: 0 25px 45px rgba(0,0,0,0.2);
                animation: fadeInUp 0.6s ease;
            }
            @keyframes fadeInUp {
                from { opacity: 0; transform: translateY(30px); }
                to { opacity: 1; transform: translateY(0); }
            }
            h2 { text-align: center; color: #0277bd; margin-bottom: 30px; font-weight: 600; }
            input, select {
                width: 100%;
                padding: 12px 16px;
                margin-bottom: 15px;
                border: 2px solid #b3e5fc;
                border-radius: 12px;
                font-size: 15px;
                transition: 0.3s;
            }
            input:focus, select:focus { outline: none; border-color: #4fc3f7; box-shadow: 0 0 0 3px rgba(79,195,247,0.2); }
            button {
                width: 100%;
                background: linear-gradient(135deg, #4fc3f7, #0288d1);
                color: white;
                padding: 12px;
                border: none;
                border-radius: 12px;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
                transition: 0.3s;
            }
            button:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(2,136,209,0.4); }
            .alert-error {
                background: #f8d7da;
                color: #721c24;
                padding: 12px;
                border-radius: 10px;
                margin-bottom: 20px;
                border-left: 4px solid #dc3545;
            }
            .demo-info {
                margin-top: 20px;
                padding: 12px;
                background: linear-gradient(135deg, #e1f5fe, #b3e5fc);
                border-radius: 10px;
                font-size: 12px;
                color: #0277bd;
                text-align: center;
            }
        </style>
    </head>
    <body>
        <div class="login-container">
            <h2>🔐 Login Sistem Pengaduan</h2>
            <?php if(isset($error)) echo "<div class='alert-error'>❌ $error</div>"; ?>
            <form method="post">
                <input type="text" name="username" placeholder="Username / NIS" required>
                <input type="password" name="password" placeholder="Password" required>
                <select name="level" required>
                    <option value="">-- Pilih Level --</option>
                    <option value="admin">👨‍💼 Admin</option>
                    <option value="siswa">👨‍🎓 Siswa</option>
                </select>
                <button type="submit" name="login">Login</button>
            </form>
            <div class="demo-info">
                <strong>📋 Demo Akun:</strong><br>
                👨‍💼 Admin: username = admin | password = admin<br>
                👨‍🎓 Siswa: NIS = 12345 | password = 123 (Budi)<br>
                👨‍🎓 Siswa: NIS = 12346 | password = 123 (Andi)<br>
                👩‍🎓 Siswa: NIS = 12347 | password = 123 (Citra)<br>
                👨‍🎓 Siswa: NIS = 12348 | password = 123 (Dodi)<br>
                👩‍🎓 Siswa: NIS = 12349 | password = 123 (Eka)
            </div>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// ========== FUNGSI LOGOUT ==========
if (isset($_GET['logout'])) {
    session_destroy();
    header("location: index.php");
    exit();
}

// ========== FUNGSI CRUD ==========

// CREATE - Tambah Aspirasi
if (isset($_POST['simpan_aspirasi'])) {
    if (isset($_SESSION['admin']) && !empty($_POST['nis_custom'])) {
        $nis = mysqli_real_escape_string($conn, $_POST['nis_custom']);
    } else {
        $nis = $_SESSION['siswa'] ?? '12345';
    }
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    
    $query = "INSERT INTO aspirasi (nis, id_kategori, lokasi, keterangan, status, tanggal) 
              VALUES ('$nis', '$kategori', '$lokasi', '$keterangan', 'Menunggu', CURDATE())";
    
    if (mysqli_query($conn, $query)) {
        header("location: index.php?page=read&success=1");
        exit();
    } else {
        $error = "Gagal: " . mysqli_error($conn);
    }
}

// UPDATE - Edit Status & Feedback
if (isset($_POST['update_aspirasi']) && isset($_SESSION['admin'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id_aspirasi']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $feedback = mysqli_real_escape_string($conn, $_POST['feedback']);
    
    $query = "UPDATE aspirasi SET status='$status', feedback='$feedback' WHERE id_aspirasi='$id'";
    
    if (mysqli_query($conn, $query)) {
        header("location: index.php?page=read&success=1");
        exit();
    } else {
        $error = "Gagal update: " . mysqli_error($conn);
    }
}

// PROSES - Update status ke "Diproses"
if (isset($_GET['proses']) && isset($_SESSION['admin'])) {
    $id = mysqli_real_escape_string($conn, $_GET['proses']);
    $query = "UPDATE aspirasi SET status='Diproses' WHERE id_aspirasi='$id'";
    if (mysqli_query($conn, $query)) {
        header("location: index.php?page=read&success=1");
        exit();
    }
}

// SELESAI - Update status ke "Selesai"
if (isset($_GET['selesai']) && isset($_SESSION['admin'])) {
    $id = mysqli_real_escape_string($conn, $_GET['selesai']);
    $query = "UPDATE aspirasi SET status='Selesai' WHERE id_aspirasi='$id'";
    if (mysqli_query($conn, $query)) {
        header("location: index.php?page=read&success=1");
        exit();
    }
}

// DELETE - Hapus Aspirasi
if (isset($_GET['hapus']) && isset($_SESSION['admin'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    $query = "DELETE FROM aspirasi WHERE id_aspirasi='$id'";
    mysqli_query($conn, $query);
    header("location: index.php?page=read&success=1");
    exit();
}

// Ambil data untuk EDIT
$edit_data = null;
if (isset($_GET['edit']) && isset($_SESSION['admin'])) {
    $id = mysqli_real_escape_string($conn, $_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM aspirasi WHERE id_aspirasi='$id'");
    $edit_data = mysqli_fetch_assoc($result);
}

// Ambil semua data aspirasi
$query = "SELECT aspirasi.*, kategori.nama_kategori, siswa.nama 
          FROM aspirasi 
          JOIN kategori ON aspirasi.id_kategori = kategori.id_kategori
          JOIN siswa ON aspirasi.nis = siswa.nis
          ORDER BY aspirasi.tanggal DESC";
$data = mysqli_query($conn, $query);

// Statistik
$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM aspirasi"));
$menunggu = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM aspirasi WHERE status='Menunggu'"));
$diproses = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM aspirasi WHERE status='Diproses'"));
$selesai = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM aspirasi WHERE status='Selesai'"));

// Ambil daftar siswa
$daftar_siswa = mysqli_query($conn, "SELECT nis, nama FROM siswa ORDER BY nama");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengaduan Sekolah</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding: 20px;
            background: linear-gradient(135deg, #89d1f0 0%, #5bb0db 100%);
            position: relative;
        }
        
        /* Background dengan efek partikel biru */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="10" cy="10" r="2" fill="rgba(255,255,255,0.15)"/><circle cx="30" cy="20" r="1.5" fill="rgba(255,255,255,0.15)"/><circle cx="50" cy="30" r="2" fill="rgba(255,255,255,0.15)"/><circle cx="70" cy="15" r="1.8" fill="rgba(255,255,255,0.15)"/><circle cx="85" cy="40" r="2.2" fill="rgba(255,255,255,0.15)"/><circle cx="20" cy="60" r="1.5" fill="rgba(255,255,255,0.15)"/><circle cx="45" cy="70" r="2" fill="rgba(255,255,255,0.15)"/><circle cx="65" cy="80" r="1.8" fill="rgba(255,255,255,0.15)"/><circle cx="90" cy="70" r="1.5" fill="rgba(255,255,255,0.15)"/></svg>') repeat;
            pointer-events: none;
            z-index: 0;
        }
        
        /* WARNA UNTUK ADMIN - BIRU MUDA */
        body.admin-mode {
            background: linear-gradient(135deg, #89cef0 0%, #5bc6db 100%);
        }
        body.admin-mode .container {
            background: linear-gradient(135deg, rgba(91, 192, 223, 0.95), rgba(187, 222, 251, 0.95));
            backdrop-filter: blur(5px);
            border: none;
            box-shadow: 0 25px 45px rgba(0,0,0,0.2);
        }
        body.admin-mode nav {
            background: linear-gradient(135deg, #0288d1, #4fc3f7);
        }
        body.admin-mode h1, body.admin-mode h2 {
            color: #0277bd;
        }
        body.admin-mode th {
            background: linear-gradient(135deg, #0288d1, #4fc3f7);
        }
        body.admin-mode .stat-card {
            background: linear-gradient(135deg, #0288d1, #4fc3f7);
        }
        
        /* WARNA UNTUK SISWA - BIRU MUDA */
        body.siswa-mode {
            background: linear-gradient(135deg, #89CFF0 0%, #5BC0DB 100%);
        }
        body.siswa-mode .container {
            background: linear-gradient(135deg, rgba(91, 192, 223, 0.95), rgba(187, 222, 251, 0.95));
            backdrop-filter: blur(5px);
            border: none;
            box-shadow: 0 25px 45px rgba(0,0,0,0.2);
        }
        body.siswa-mode nav {
            background: linear-gradient(135deg, #0288d1, #4fc3f7);
        }
        body.siswa-mode h1, body.siswa-mode h2 {
            color: #0277bd;
        }
        body.siswa-mode th {
            background: linear-gradient(135deg, #0288d1, #4fc3f7);
        }
        body.siswa-mode .stat-card {
            background: linear-gradient(135deg, #0288d1, #4fc3f7);
        }
        
        .container {
            max-width: 1400px;
            margin: 20px auto;
            padding: 30px;
            border-radius: 24px;
            box-shadow: 0 25px 45px rgba(0,0,0,0.15);
            animation: fadeInUp 0.6s ease;
            position: relative;
            z-index: 1;
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        h1 { margin-bottom: 10px; font-size: 28px; font-weight: 700; }
        h2 { border-left: 5px solid #4fc3f7; padding-left: 15px; margin: 25px 0 20px 0; font-weight: 600; }
        h3 { margin-bottom: 15px; font-weight: 600; }
        
        nav {
            padding: 15px 25px;
            border-radius: 18px;
            margin-bottom: 30px;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        
        .nav-links { display: flex; gap: 20px; flex-wrap: wrap; }
        
        nav a {
            color: white;
            text-decoration: none;
            padding: 8px 20px;
            border-radius: 30px;
            transition: 0.3s;
            cursor: pointer;
            font-weight: 500;
        }
        
        nav a:hover { background: rgba(255,255,255,0.25); transform: translateY(-2px); }
        
        .user-info { color: white; background: rgba(255,255,255,0.25); padding: 8px 20px; border-radius: 30px; font-weight: 500; }
        
        .refresh-btn {
            background: rgba(255,255,255,0.3);
            padding: 8px 20px;
            border-radius: 30px;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }
        
        .refresh-btn:hover { background: rgba(255,255,255,0.5); transform: rotate(180deg); }
        
        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
            background: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            border: none;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }
        
        .form-row { display: flex; flex-direction: column; gap: 8px; }
        label { font-weight: 600; color: #0289d1; }
        
        input, select, textarea {
            padding: 12px 16px;
            border: 2px solid #b3e5fc;
            border-radius: 12px;
            font-size: 15px;
            width: 100%;
            transition: 0.3s;
            background: white;
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #d1021e;
            box-shadow: 0 0 0 4px rgba(2,136,209,0.1);
        }
        
        textarea { height: 100px; resize: vertical; }
        
        button, .btn {
            background: linear-gradient(135deg, #02a1d1, #4fb9f7);
            color: white;
            padding: 12px 28px;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: 0.3s;
        }
        
        button:hover, .btn:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(2,136,209,0.4); }
        .btn-danger { background: linear-gradient(135deg, #e74c3c, #c0392b); }
        .btn-success { background: linear-gradient(135deg, #27ae60, #1e8449); }
        .btn-warning { background: linear-gradient(135deg, #f39c12, #e67e22); }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            background: white;
        }
        
        th {
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        td { padding: 12px 15px; border-bottom: 1px solid #b3e5fc; vertical-align: middle; }
        tr:hover { background-color: #e1f5fe; }
        
        .badge {
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: bold;
            color: white;
            display: inline-block;
            text-transform: uppercase;
        }
        
        .bg-menunggu { background: #e67e22; }
        .bg-diproses { background: #0288d1; }
        .bg-selesai { background: #27ae60; }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
            margin: 30px 0;
        }
        
        .stat-card {
            padding: 30px;
            border-radius: 20px;
            color: white;
            text-align: center;
            transition: all 0.3s;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .stat-card:hover { transform: translateY(-8px); }
        .stat-card h3 { font-size: 14px; text-transform: uppercase; color: white; margin: 0; opacity: 0.9; letter-spacing: 1px; }
        .stat-card p { font-size: 38px; font-weight: bold; margin-top: 10px; }
        
        .bg-total { background: linear-gradient(135deg, #02bcd1, #4fdbf7); }
        .bg-menunggu-card { background: linear-gradient(135deg, #e67e22, #d35400); }
        .bg-diproses-card { background: linear-gradient(135deg, #029dd1, #4fb7f7); }
        .bg-selesai-card { background: linear-gradient(135deg, #27ae60, #1e8449); }
        
        .alert-success {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            border-left: 5px solid #28a745;
            animation: slideInRight 0.4s ease;
            font-weight: 500;
        }
        
        .alert-error {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            color: #721c24;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            border-left: 5px solid #dc3545;
            animation: slideInRight 0.4s ease;
            font-weight: 500;
        }
        
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        .action-buttons { display: flex; gap: 8px; flex-wrap: wrap; }
        .btn-small { padding: 6px 14px; font-size: 12px; border-radius: 20px; display: inline-block; text-decoration: none; color: white; font-weight: 500; transition: 0.2s; }
        .btn-small:hover { transform: scale(1.05); }
        
        .feedback-box {
            background: #e1f5fe;
            padding: 8px 12px;
            border-radius: 10px;
            font-style: italic;
            color: #026fbd;
            font-size: 12px;
            max-width: 200px;
        }
        
        .keterangan-rusak {
            background: #fff3e0;
            border-left: 4px solid #ff9800;
            padding: 8px 12px;
            border-radius: 10px;
            font-size: 13px;
            color: #e65100;
        }
        
        @media (max-width: 768px) {
            .container { padding: 20px; }
            table { display: block; overflow-x: auto; }
            .stats-grid { grid-template-columns: 1fr; }
            .action-buttons { flex-direction: column; }
            nav { flex-direction: column; text-align: center; }
            .nav-links { justify-content: center; }
        }
    </style>
</head>
<body class="<?= isset($_SESSION['admin']) ? 'admin-mode' : 'siswa-mode' ?>">
    <div class="container">
        <!-- NAVIGASI -->
        <nav>
            <div class="nav-links">
                <a href="#" onclick="showSection('dashboard')">📊 Dashboard</a>
                <a href="#" onclick="showSection('create')">📝 Kirim Pengaduan</a>
                <a href="#" onclick="showSection('read')">📋 Data Aspirasi</a>
                <div class="refresh-btn" onclick="refreshPage()">🔄 Refresh</div>
            </div>
            <div class="user-info">
                👋 <?= isset($_SESSION['admin']) ? 'Admin: ' . $_SESSION['admin'] : (isset($_SESSION['siswa']) ? 'Siswa: ' . ($_SESSION['nama_siswa'] ?? $_SESSION['siswa']) : '') ?>
                | <a href="?logout=1" style="color: white; text-decoration: none;">🚪 Logout</a>
            </div>
        </nav>

        <!-- NOTIFIKASI -->
        <?php if(isset($_GET['success'])): ?>
            <div class="alert-success">✅ Operasi berhasil dilakukan!</div>
        <?php endif; ?>
        <?php if(isset($error)): ?>
            <div class="alert-error">❌ <?= $error ?></div>
        <?php endif; ?>

        <!-- SECTION DASHBOARD -->
        <div id="dashboardSection">
            <h1>📊 Dashboard  <?= isset($_SESSION['admin']) ? 'Admin' : 'Siswa' ?></h1>
            <p>Selamat datang di Sistem Pengaduan Sarana Sekolah</p>
            
            <div class="stats-grid">
                <div class="stat-card bg-total">
                    <h3>Total Aspirasi</h3>
                    <p><?= $total ?></p>
                </div>
                <div class="stat-card bg-menunggu-card">
                    <h3>Menunggu</h3>
                    <p><?= $menunggu ?></p>
                </div>
                <div class="stat-card bg-diproses-card">
                    <h3>Diproses</h3>
                    <p><?= $diproses ?></p>
                </div>
                <div class="stat-card bg-selesai-card">
                    <h3>Selesai</h3>
                    <p><?= $selesai ?></p>
                </div>
            </div>
        </div>

        <!-- SECTION CREATE (TAMBAH DATA) -->
        <div id="createSection" style="display: none;">
            <h2>📝 Form Kirim Pengaduan</h2>
            <form method="post">
                <?php if(isset($_SESSION['admin'])): ?>
                <div class="form-row">
                    <label>Pilih Siswa (NIS)</label>
                    <select name="nis_custom" required>
                        <option value="">-- Pilih Siswa --</option>
                        <?php 
                        mysqli_data_seek($daftar_siswa, 0);
                        while($sis = mysqli_fetch_array($daftar_siswa)): ?>
                        <option value="<?= $sis['nis'] ?>"><?= $sis['nis'] ?> - <?= $sis['nama'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <?php endif; ?>
                <div class="form-row">
                    <label>Kategori Pengaduan</label>
                    <select name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php
                        $kategori = mysqli_query($conn, "SELECT * FROM kategori");
                        while($k = mysqli_fetch_array($kategori)):
                        ?>
                        <option value="<?= $k['id_kategori'] ?>"><?= $k['nama_kategori'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-row">
                    <label>Lokasi</label>
                    <input type="text" name="lokasi" placeholder="Contoh: Ruang Kelas X RPL, Lantai 2" required>
                </div>
                <div class="form-row">
                    <label>Keterangan / Detail Masalah (Yang Rusak)</label>
                    <textarea name="keterangan" placeholder="Jelaskan detail kerusakan yang ditemukan..." required></textarea>
                </div>
                <button type="submit" name="simpan_aspirasi">📤 Kirim Pengaduan</button>
            </form>
        </div>

        <!-- SECTION READ -->
        <div id="readSection" style="display: none;">
            <h2>📋 Daftar Aspirasi Siswa</h2>
            <p>Gunakan tombol aksi untuk mengelola data.</p>
            
            <!-- FORM EDIT -->
            <?php if($edit_data && isset($_SESSION['admin'])): ?>
            <div style="background: #fff3cd; border: 1px solid #ffc107; border-radius: 16px; padding: 20px; margin-bottom: 20px;">
                <h3>✏️ Edit Aspirasi</h3>
                <form method="post">
                    <input type="hidden" name="id_aspirasi" value="<?= $edit_data['id_aspirasi'] ?>">
                    <div class="form-row">
                        <label>Status</label>
                        <select name="status">
                            <option value="Menunggu" <?= $edit_data['status']=='Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                            <option value="Diproses" <?= $edit_data['status']=='Diproses' ? 'selected' : '' ?>>Diproses</option>
                            <option value="Selesai" <?= $edit_data['status']=='Selesai' ? 'selected' : '' ?>>Selesai</option>
                        </select>
                    </div>
                    <div class="form-row">
                        <label>Feedback</label>
                        <textarea name="feedback" placeholder="Tulis feedback untuk siswa..."><?= htmlspecialchars($edit_data['feedback']) ?></textarea>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" name="update_aspirasi" class="btn-success">💾 Simpan Perubahan</button>
                        <a href="?page=read" class="btn btn-danger">Batal</a>
                    </div>
                </form>
            </div>
            <?php endif; ?>
            
            <!-- TABEL DATA -->
            <div style="overflow-x: auto;">
                <table border="0" cellpadding="0" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Keterangan (Yang Rusak)</th>
                            <th>Status</th>
                            <th>Feedback</th>
                            <?php if(isset($_SESSION['admin'])): ?>
                                <th>Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($data) > 0): ?>
                            <?php while($d = mysqli_fetch_array($data)): ?>
                                <?php 
                                if(isset($_SESSION['siswa']) && $d['nis'] != $_SESSION['siswa']) {
                                    continue;
                                }
                                ?>
                            <tr>
                                <td><?= $d['id_aspirasi'] ?></td>
                                <td><?= date('d/m/Y', strtotime($d['tanggal'])) ?></td>
                                <td><?= htmlspecialchars($d['nis']) ?></td>
                                <td><?= htmlspecialchars($d['nama']) ?></td>
                                <td><?= htmlspecialchars($d['nama_kategori']) ?></td>
                                <td><?= htmlspecialchars($d['lokasi'] ?? '-') ?></td>
                                <td class="keterangan-rusak"><?= htmlspecialchars($d['keterangan']) ?></td>
                                <td>
                                    <span class="badge bg-<?= strtolower($d['status']) ?>">
                                        <?= $d['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <?= !empty($d['feedback']) ? '<div class="feedback-box">' . htmlspecialchars($d['feedback']) . '</div>' : '-' ?>
                                </td>
                                <?php if(isset($_SESSION['admin'])): ?>
                                <td class="action-buttons">
                                    <?php if($d['status'] == 'Menunggu'): ?>
                                        <a href="index.php?proses=<?= $d['id_aspirasi'] ?>&page=read" class="btn-small" style="background:#0288d1;" onclick="return confirm('Ubah status menjadi DIPROSES?')">🔄 Proses</a>
                                    <?php endif; ?>
                                    <?php if($d['status'] == 'Diproses'): ?>
                                        <a href="index.php?selesai=<?= $d['id_aspirasi'] ?>&page=read" class="btn-small" style="background:#27ae60;" onclick="return confirm('Ubah status menjadi SELESAI?')">✅ Selesai</a>
                                    <?php endif; ?>
                                    <a href="index.php?edit=<?= $d['id_aspirasi'] ?>&page=read" class="btn-small" style="background:#f39c12;">✏️ Edit</a>
                                    <a href="index.php?hapus=<?= $d['id_aspirasi'] ?>&page=read" class="btn-small" style="background:#e74c3c;" onclick="return confirm('Yakin ingin menghapus data ini?')">🗑️ Hapus</a>
                                </td>
                                <?php endif; ?>
                            <tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="<?= isset($_SESSION['admin']) ? '10' : '9' ?>" style="text-align: center;">Belum ada data aspirasi</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function showSection(section) {
            var dashboard = document.getElementById('dashboardSection');
            var create = document.getElementById('createSection');
            var read = document.getElementById('readSection');
            
            if(dashboard) dashboard.style.display = 'none';
            if(create) create.style.display = 'none';
            if(read) read.style.display = 'none';
            
            if (section === 'dashboard' && dashboard) {
                dashboard.style.display = 'block';
            } else if (section === 'create' && create) {
                create.style.display = 'block';
            } else if (section === 'read' && read) {
                read.style.display = 'block';
            }
        }
        
        function refreshPage() {
            location.reload();
        }
        
        window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);
            const page = urlParams.get('page');
            if (page === 'create') {
                showSection('create');
            } else if (page === 'read') {
                showSection('read');
            } else {
                showSection('dashboard');
            }
        }
        
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert-success, .alert-error');
            alerts.forEach(function(alert) {
                alert.style.opacity = '0';
                setTimeout(function() {
                    if(alert && alert.remove) alert.remove();
                }, 300);
            });
        }, 3000);
    </script>
</body>
</html>