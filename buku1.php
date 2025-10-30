<?php
session_start();
include "koneksi.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    die("Buku tidak ditemukan.");
}

$sql = "SELECT * FROM buku WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$buku = $result->fetch_assoc();

if (!$buku) {
    die("Data buku tidak tersedia.");
}

// Cek session success dan error
$show_success = false;
$show_error = false;

if (isset($_SESSION['success'])) {
    $success_message = $_SESSION['success'];
    $show_success = true;
    unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
    $error_message = $_SESSION['error'];
    $show_error = true;
    unset($_SESSION['error']);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Buku - <?= htmlspecialchars($buku['judul']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <style>
        /* ------------------ GLOBAL STYLE ------------------ */
        body {
            margin: 0;
            background-color: #f4f6f8;
            font-family: 'Poppins', sans-serif;
            color: #2c3e50;
        }

        a {
            text-decoration: none;
        }

        /* ------------------ ALERT STYLE ------------------ */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin: 20px auto;
            width: 80%;
            text-align: center;
            animation: fadeIn 0.5s;
            position: relative;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .close-alert {
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ------------------ HEADER & NAVBAR ------------------ */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 60px;
            background-color: #2c3e59;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            position: sticky;
            top: 0;
            z-index: 1000;
            color: white;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo img {
            height: 60px;
        }

        .logo .title {
            font-size: 16px;
            font-weight: bold;
            margin: 0;
        }

        .logo .subtitle {
            font-size: 13px;
            margin: 0;
            opacity: 0.85;
        }

        nav {
            display: flex;
            gap: 25px;
            align-items: center;
        }

        nav a {
            color: white;
            font-size: 14px;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        nav a:hover {
            background-color: rgba(255, 255, 255, 0.25);
        }

        nav a.active {
            background-color: #f39c12;
            color: #fff;
            font-weight: 600;
        }

        /* ------------------ MAIN CONTAINER ------------------ */
        .container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 20px;
        }

        .detail-container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        .detail-flex {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .detail-container img {
            max-width: 250px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .detail-info {
            flex: 1;
            min-width: 250px;
        }

        .detail-info h2 {
            margin-top: 0;
            color: #34495e;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 15px;
            background: orange;
            color: white;
            border-radius: 6px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #e67e22;
        }

        .btn-back {
            background: #3498db;
        }

        .btn-back:hover {
            background: #2980b9;
        }

        .sinopsis {
            margin-top: 30px;
            padding: 20px;
            background: #f9f9f9;
            border-left: 5px solid #3498db;
            border-radius: 6px;
        }

        .sinopsis h3 {
            margin-top: 0;
            color: #2c3e50;
        }

        /* ------------------ FOOTER ------------------ */
        footer {
            background-color: #2c3e59;
            color: white;
            padding: 40px 60px 20px;
            font-size: 14px;
            margin-top: 40px;
        }

        .footer-container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 30px;
        }

        .footer-left img {
            height: 50px;
            margin-bottom: 10px;
        }

        .footer-left p {
            margin: 5px 0;
            max-width: 250px;
        }

        .footer-bottom {
            border-top: 1px solid #ffffff33;
            margin-top: 30px;
            padding-top: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
        }

        /* ------------------ TOMBOL PANAH KE ATAS ------------------ */
        #toTop {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #f1c40f;
            color: #2c3e59;
            font-size: 22px;
            border: none;
            padding: 12px 16px;
            border-radius: 50%;
            cursor: pointer;
            display: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            z-index: 9999;
        }

        #toTop:hover {
            background: #e1b900;
            transform: scale(1.1);
        }
    </style>
</head>

<body>
    <!-- Alert Section -->
    <?php if ($show_success): ?>
        <div class="alert alert-success">
            ✅ <?= htmlspecialchars($success_message) ?>
            <button class="close-alert" onclick="this.parentElement.style.display='none'">×</button>
        </div>
    <?php endif; ?>

    <?php if ($show_error): ?>
        <div class="alert alert-error">
            ❌ <?= htmlspecialchars($error_message) ?>
            <button class="close-alert" onclick="this.parentElement.style.display='none'">×</button>
        </div>
    <?php endif; ?>

    <!-- Header -->
    <header>
        <div class="logo">
            <img src="gambar/perpus.png" alt="Logo">
            <div>
                <p class="title">📘 Sistem Informasi</p>
                <p class="subtitle">Perpustakaan Digital 💻</p>
            </div>
        </div>
        <nav>
            <a href="index.php" class="active">🏠 Beranda</a>
            <a href="buku.php">📚 Kategori Buku</a>
            <a href="profil.php">🏫 Profil</a>
            <?php if (isset($_SESSION['username'])): ?>
                <a href="logout.php">🚪 Logout</a>
            <?php else: ?>
                <a href="login.php">🔑 Login</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- Konten Buku -->
    <div class="container">
        <div class="detail-container">
            <div class="detail-flex">
                <img src="buku/<?= htmlspecialchars($buku['gambar']) ?>" onerror="this.src='buku/default.jpg'" alt="<?= htmlspecialchars($buku['judul']) ?>">
                <div class="detail-info">
                    <h2><?= htmlspecialchars($buku['judul']) ?></h2>
                    <p><strong>Pengarang:</strong> <?= htmlspecialchars($buku['pengarang']) ?></p>
                    <p><strong>Penerbit:</strong> <?= htmlspecialchars($buku['penerbit']) ?></p>
                    <p><strong>Tahun:</strong> <?= htmlspecialchars($buku['tahun']) ?></p>
                    <p><strong>Stok:</strong> <?= htmlspecialchars($buku['quantity']) ?></p>
                    <a href="pinjam.php?id=<?= $buku['id'] ?>" class="btn">📖 Pinjam Buku</a>
                    <a href="buku.php" class="btn btn-back">⬅ Kembali</a>
                </div>
            </div>

            <?php if (!empty($buku['deskripsi'])): ?>
                <div class="sinopsis">
                    <h3>📖 Sinopsis / Deskripsi</h3>
                    <p><?= nl2br(htmlspecialchars($buku['deskripsi'])) ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-left">
                <img src="gambar/logo.jpeg" alt="Logo">
                <p><strong>📘 SMK PERINTIS</strong></p>
                <p>Badan Standar, Kurikulum, dan Asesmen Pendidikan.<br>
                    Kementerian Pendidikan Dasar dan Menengah. 🎓</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2025 Sistem Informasi Perpustakaan Digital 📚 </p>
        </div>
    </footer>

    <!-- Tombol Panah ke Atas -->
    <button id="toTop" title="Kembali ke atas">⬆️</button>

    <script>
        const toTop = document.getElementById("toTop");
        window.addEventListener("scroll", () => {
            toTop.style.display = window.scrollY > 300 ? "block" : "none";
        });
        toTop.addEventListener("click", () => {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    </script>
</body>
</html>
