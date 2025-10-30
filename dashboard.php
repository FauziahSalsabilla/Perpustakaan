<?php
session_start();
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$username = $_SESSION['username'];
$user_id = $_SESSION['user_id']; // Pastikan diset saat login

require_once 'koneksi.php';

// Fungsi Statistik
function getStatistics($role, $user_id, $conn)
{
    $stats = [];

    if ($role == 'admin') {
        $stats['total_buku'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM buku"))['total'];
        $stats['total_users'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='user'"))['total'];
        $stats['peminjaman_aktif'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pinjam WHERE status='dipinjam'"))['total'];
    } else {
        $stats['buku_dipinjam'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pinjam WHERE user_id='$user_id' AND status='dipinjam'"))['total'];
        $today = date('Y-m-d');
        $stats['harus_dikembalikan'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pinjam WHERE user_id='$user_id' AND status='dipinjam' AND tanggal_kembali <= DATE_ADD('$today', INTERVAL 3 DAY)"))['total'];
        $stats['total_dibaca'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pinjam WHERE user_id='$user_id' AND status='dikembalikan'"))['total'];
    }

    return $stats;
}

$statistics = getStatistics($role, $user_id, $conn);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Sistem Perpustakaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        /* ====== STYLE DASAR ====== */
        * {
            margin: 0; padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            background-color: #5a80b1;
            color: #fff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ====== HEADER ====== */
        header {
            background-color: #2c3e59;
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 60px;
            position: sticky; top: 0; z-index: 1000;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .logo { display: flex; align-items: center; gap: 10px; }
        .logo img { height: 45px; }
        .title { font-weight: 600; font-size: 15px; }
        .subtitle { font-size: 12px; opacity: 0.9; }

        nav { display: flex; gap: 20px; align-items: center; }
        nav a {
            color: white; text-decoration: none; font-size: 14px;
            transition: color 0.3s ease;
        }
        nav a:hover { color: #f1c40f; }

        .user-info {
            display: flex; align-items: center; gap: 10px;
            background: rgba(255,255,255,0.1);
            padding: 8px 15px; border-radius: 20px;
        }
        .user-role {
            background: orange; color: white;
            padding: 4px 10px; border-radius: 12px;
            font-size: 12px; font-weight: 600;
        }
        .btn-logout {
            background-color: #e74c3c;
            border: none; padding: 8px 16px;
            color: white; border-radius: 5px;
            cursor: pointer; font-size: 14px;
            transition: background-color 0.3s ease;
        }
        .btn-logout:hover { background-color: #c0392b; }

        /* ====== ISI DASHBOARD ====== */
        .dashboard-container { flex-grow: 1; padding: 40px 60px; }
        .welcome-section {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 30px; margin-bottom: 30px;
            border: 1px solid rgba(255,255,255,0.2);
        }
        .welcome-section h1 { font-size: 26px; margin-bottom: 10px; }
        .welcome-section p { font-size: 15px; opacity: 0.9; }

        /* Statistik */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px; margin-bottom: 40px;
        }
        .stat-card {
            background: rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 25px;
            border: 1px solid rgba(255,255,255,0.2);
            transition: transform 0.3s ease;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-card.admin { border-left: 4px solid #e74c3c; }
        .stat-card.user { border-left: 4px solid #2ecc71; }
        .stat-icon { font-size: 24px; margin-bottom: 10px; }
        .stat-number { font-size: 30px; font-weight: 700; }
        .stat-label { font-size: 14px; opacity: 0.8; }

        /* ====== ACTION CARD ====== */
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }
        .action-card {
            background: rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 25px;
            border: 1px solid rgba(255,255,255,0.2);
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .action-card:hover { background: rgba(255,255,255,0.15); transform: translateY(-3px); }
        .action-card h3 { margin-bottom: 10px; font-size: 18px; }
        .action-card p { font-size: 14px; opacity: 0.8; margin-bottom: 15px; }
        .btn-action {
            background: orange; border: none; color: white;
            padding: 8px 16px; border-radius: 6px;
            cursor: pointer; transition: background 0.3s ease;
        }
        .btn-action:hover { background: #e69500; }

        /* ====== FOOTER BARU ====== */
        footer {
            background-color: #2c3e59;
            color: white;
            padding: 40px 60px 20px 60px;
            text-align: center;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .footer-container {
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            gap: 10px;
        }
        .footer-container img {
            height: 60px; border-radius: 8px;
        }
        .footer-container p {
            font-size: 13px;
            line-height: 1.6;
            opacity: 0.9;
        }
        .footer-bottom {
            margin-top: 15px;
            font-size: 12px;
            border-top: 1px solid rgba(255,255,255,0.2);
            padding-top: 10px;
            opacity: 0.8;
        }

        /* Tombol Ke Atas */
        #toTop {
            position: fixed; bottom: 25px; right: 25px;
            background-color: #f1c40f; color: #000;
            border: none; border-radius: 50%;
            font-size: 20px; padding: 12px 14px;
            cursor: pointer; display: none;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
            transition: background 0.3s, transform 0.3s;
        }
        #toTop:hover { background-color: #ffe05d; transform: translateY(-5px); }
    </style>
</head>

<body>
    <!-- ===== HEADER ===== -->
    <header>
        <div class="logo">
            <img src="gambar/perpus.png" alt="Logo">
            <div>
                <p class="title">📘 Sistem Informasi</p>
                <p class="subtitle">Perpustakaan Digital 💻</p>
            </div>
        </div>
        <nav>
            <a href="dashboard.php">🏠 Home</a>
<a href="buku.php">📚 Katalog Buku</a>
<a href="users.php">👥 Kelola User</a>
            <?php if ($role == 'admin'): ?>
        <a href="manage-books.php">📖 Kelola Buku</a>
            <?php endif; ?>
            <div class="user-info">
                <span>Halo, <?= htmlspecialchars($username) ?></span>
                <span class="user-role"><?= ucfirst($role) ?></span>
            </div>
            <a href="logout.php" class="btn-logout">Logout</a>
        </nav>
    </header>

    <!-- ===== ISI DASHBOARD ===== -->
    <div class="dashboard-container">
        <div class="welcome-section">
            <h1>👋 Selamat Datang, <?= htmlspecialchars($username) ?>!</h1>
            <p>Anda login sebagai <strong><?= ucfirst($role) ?></strong>. <?= $role == 'admin' ? 'Anda memiliki akses penuh untuk mengelola sistem.' : 'Nikmati akses ke koleksi buku digital kami.' ?></p>
        </div>

        <!-- Statistik -->
        <div class="stats-grid">
            <?php if ($role == 'admin'): ?>
                <div class="stat-card admin">
                    <div class="stat-icon">📚</div>
                    <div class="stat-number"><?= $statistics['total_buku'] ?></div>
                    <div class="stat-label">Total Buku</div>
                </div>
                <div class="stat-card admin">
                    <div class="stat-icon">👥</div>
                    <div class="stat-number"><?= $statistics['total_users'] ?></div>
                    <div class="stat-label">Pengguna Terdaftar</div>
                </div>
                <div class="stat-card admin">
                    <div class="stat-icon">📖</div>
                    <div class="stat-number"><?= $statistics['peminjaman_aktif'] ?></div>
                    <div class="stat-label">Peminjaman Aktif</div>
                </div>
            <?php else: ?>
                <div class="stat-card user">
                    <div class="stat-icon">📚</div>
                    <div class="stat-number"><?= $statistics['buku_dipinjam'] ?></div>
                    <div class="stat-label">Buku Dipinjam</div>
                </div>
                <div class="stat-card user">
                    <div class="stat-icon">⏰</div>
                    <div class="stat-number"><?= $statistics['harus_dikembalikan'] ?></div>
                    <div class="stat-label">Harus Dikembalikan</div>
                </div>
                <div class="stat-card user">
                    <div class="stat-icon">📖</div>
                    <div class="stat-number"><?= $statistics['total_dibaca'] ?></div>
                    <div class="stat-label">Total Buku Dibaca</div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Aksi -->
        <div class="actions-grid">
            <?php if ($role == 'admin'): ?>
                <div class="action-card" onclick="location.href='buku.php'">
                    <h3>📋 Kelola Buku</h3>
                    <p>Tambah, edit, atau hapus buku dari katalog perpustakaan.</p>
                    <button class="btn-action">Kelola</button>
                </div>
                <div class="action-card" onclick="location.href='users.php'">
                    <h3>👥 Kelola Pengguna</h3>
                    <p>Atur akun pengguna dan hak akses sistem.</p>
                    <button class="btn-action">Kelola</button>
                </div>
                <div class="action-card" onclick="location.href='reports.php'">
                    <h3>📊 Laporan</h3>
                    <p>Lihat laporan peminjaman dan statistik perpustakaan.</p>
                    <button class="btn-action">Lihat</button>
                </div>
            <?php else: ?>
                <div class="action-card" onclick="location.href='buku.php'">
                    <h3>📚 Jelajahi Buku</h3>
                    <p>Temukan buku-buku menarik dan favorit Anda.</p>
                    <button class="btn-action">Jelajahi</button>
                </div>
                <div class="action-card" onclick="location.href='my-books.php'">
                    <h3>📖 Buku Saya</h3>
                    <p>Lihat daftar buku yang sedang Anda pinjam.</p>
                    <button class="btn-action">Lihat</button>
                </div>
                <div class="action-card" onclick="location.href='profile.php'">
                    <h3>👤 Profil Saya</h3>
                    <p>Atur informasi akun dan preferensi membaca.</p>
                    <button class="btn-action">Kelola</button>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ===== FOOTER ===== -->
<footer style="background-color:#2c3e59; color:white; padding:30px 60px; margin-top:50px;">
    <div style="display:flex; align-items:flex-start; gap:15px; text-align:left;">
        <img src="gambar/logo.jpeg" alt="Logo" style="height:55px; border-radius:8px;">
        <div>
            <p style="margin:0; font-weight:600; font-size:16px;">📘 SMK PERINTIS</p>
            <p style="margin:5px 0; font-size:14px; line-height:1.6;">
                Badan Standar, Kurikulum, dan Asesmen Pendidikan.<br>
                Kementerian Pendidikan Dasar dan Menengah. 🎓
            </p>
        </div>
    </div>

    <hr style="margin:20px 0; border:0.5px solid rgba(255,255,255,0.1);">

    <div style="text-align:center; font-size:13px; color:#ddd;">
        © 2025 Sistem Informasi Perpustakaan Digital 📚
    </div>
</footer>


    <!-- Tombol ke atas -->
    <button onclick="scrollToTop()" 
        style="position:fixed; bottom:25px; right:30px; 
        background-color:#f1c40f; color:white; border:none; 
        width:50px; height:50px; border-radius:50%; 
        box-shadow:0 4px 10px rgba(0,0,0,0.3); 
        cursor:pointer; font-size:20px; transition:0.3s;">
        ⬆️
    </button>

    <script>
        // Fungsi scroll ke atas
        function scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>
</footer>

</body>
</html>
