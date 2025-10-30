<?php
session_start();
include "koneksi.php";

$search   = isset($_GET['search']) ? $_GET['search'] : "";
$kategori = isset($_GET['kategori']) ? intval($_GET['kategori']) : 0;

$kategori_list = [
    1 => "Pelajaran",
    2 => "Novel",
    3 => "Komik",
    4 => "Teknologi",
    5 => "Sejarah"
];

$limit = 30;
$page  = isset($_GET['page']) ? intval($_GET['page']) : 1;
if ($page < 1) $page = 1;

$offset = ($page - 1) * $limit;

$count_sql    = "SELECT COUNT(*) as total FROM buku WHERE 1=1";
$count_params = [];
$count_types  = "";

if ($search != "") {
    $count_sql .= " AND judul LIKE ?";
    $count_params[] = "%" . $search . "%";
    $count_types   .= "s";
}
if ($kategori > 0) {
    $count_sql .= " AND id_kategori = ?";
    $count_params[] = $kategori;
    $count_types   .= "i";
}

$count_stmt = $conn->prepare($count_sql);
if (!empty($count_params)) {
    $count_stmt->bind_param($count_types, ...$count_params);
}
$count_stmt->execute();
$count_result = $count_stmt->get_result();
$total_buku   = $count_result->fetch_assoc()['total'];

$sql    = "SELECT * FROM buku WHERE 1=1";
$params = [];
$types  = "";

if ($search != "") {
    $sql .= " AND judul LIKE ?";
    $params[] = "%" . $search . "%";
    $types   .= "s";
}
if ($kategori > 0) {
    $sql .= " AND id_kategori = ?";
    $params[] = $kategori;
    $types   .= "i";
}

$sql .= " LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;
$types   .= "ii";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$kategori_nama = $kategori > 0 ? $kategori_list[$kategori] : "📚 Semua Kategori Buku";
$total_pages   = ceil($total_buku / $limit);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Buku 📖</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            background-color: #f4f6f8;
            font-family: 'Poppins', sans-serif;
            color: #2c3e50;
        }

        /* ===== HEADER NAVBAR ===== */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 60px;
            background-color: #0B2447;
            color: white;
            border-bottom: 3px solid #19376D;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo img {
            height: 60px;
        }

        .logo-text {
            line-height: 1.2;
        }

        .logo-text .title {
            font-weight: 600;
            font-size: 16px;
        }

        .logo-text .subtitle {
            font-size: 12px;
            opacity: 0.9;
        }

        nav {
            display: flex;
            gap: 25px;
            align-items: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            padding: 6px 14px;
            border-radius: 6px;
            transition: 0.3s;
        }

        nav a:hover, nav a.active {
            background-color: #576CBC;
        }

        /* ===== CONTENT ===== */
        .container {
            max-width: 1200px;
            margin: auto;
            padding: 40px 20px;
        }

        .search-box {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .search-box input,
        .search-box select {
            padding: 10px;
            font-size: 16px;
            border: 1px solid #aaa;
            border-radius: 5px;
            width: 220px;
            background-color: white;
            color: #2c3e50;
        }

        .search-box button {
            padding: 10px 20px;
            background-color: #19376D;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        .search-box button:hover {
            background-color: #576CBC;
        }

        h2 {
            text-align: center;
            margin-top: 40px;
        }

        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .book-card {
            border-radius: 10px;
            overflow: hidden;
            background: white;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .book-card:hover {
            transform: scale(1.05);
        }

        .book-card img {
            width: 100%;
            height: 240px;
            object-fit: cover;
        }

        /* PAGINATION */
        .pagination {
            margin-top: 30px;
            text-align: center;
        }

        .pagination a {
            display: inline-block;
            padding: 8px 14px;
            margin: 0 3px;
            background: #19376D;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }

        .pagination a.active {
            background: #576CBC;
            font-weight: bold;
        }

        .pagination a:hover {
            background: #0B2447;
        }

        
        footer {
            background-color: #2c3e59;
            color: white;
            padding: 40px 60px 20px 60px;
            font-size: 14px;
            position: relative;
        }
        .footer-container { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 30px; }
        .footer-left img { height: 50px; margin-bottom: 10px; }
        .footer-bottom {
            border-top: 1px solid #ffffff33;
            margin-top: 30px; padding-top: 15px;
            text-align: center; font-size: 12px;
        }

        /* Tombol Scroll ke Atas */
        #toTop {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: #f1c40f;
            color: #000;
            padding: 12px 14px;
            border-radius: 50%;
            font-size: 22px;
            border: none;
            cursor: pointer;
            display: none;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            transition: background 0.3s, transform 0.3s;
        }
        #toTop:hover {
            background-color: #ffe05d;
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <img src="gambar/perpus.png" alt="Logo">
            <div class="logo-text">
           <p class="title">📘 Sistem Informasi</p>
            <p class="subtitle">Perpustakaan Digital 💻</p>
            </div>
        </div>
        <nav>
        <a href="index.php" class="active">🏠 Beranda</a>
        <a href="buku.php">📚 Kategori Buku</a>
        <a href="profil.php">🏫 Profil</a>
        <a href="login.php">🔑 Login</a>
    </nav>
    </header>

    <div class="container">
        <form action="buku.php" method="GET" class="search-box">
            <input type="text" name="search" placeholder="🔍 Cari buku disini..." value="<?= htmlspecialchars($search) ?>">
            <select name="kategori">
                <option value="">📂 Semua Kategori</option>
                <?php foreach ($kategori_list as $id => $nama): ?>
                    <option value="<?= $id ?>" <?= $kategori == $id ? "selected" : "" ?>><?= $nama ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Cari 📚</button>
        </form>

        <h2><?= $kategori_nama ?> ✨</h2>
        <p style="text-align:center;">Menampilkan <strong><?= $total_buku ?></strong> buku hasil pencarian 📘</p>

        <div class="book-grid">
            <?php while ($row = $result->fetch_assoc()): ?>
                <a href="buku1.php?id=<?= $row['id'] ?>" class="book-card" title="<?= htmlspecialchars($row['judul']) ?>">
                    <img src="buku/<?= htmlspecialchars($row['gambar']) ?>" onerror="this.src='buku/default.jpg'" alt="<?= htmlspecialchars($row['judul']) ?>">
                </a>
            <?php endwhile; ?>
        </div>

        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?search=<?= urlencode($search) ?>&kategori=<?= $kategori ?>&page=1">« Awal</a>
                <a href="?search=<?= urlencode($search) ?>&kategori=<?= $kategori ?>&page=<?= $page - 1 ?>">‹ Sebelumnya</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?search=<?= urlencode($search) ?>&kategori=<?= $kategori ?>&page=<?= $i ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
                <a href="?search=<?= urlencode($search) ?>&kategori=<?= $kategori ?>&page=<?= $page + 1 ?>">Selanjutnya ›</a>
                <a href="?search=<?= urlencode($search) ?>&kategori=<?= $kategori ?>&page=<?= $total_pages ?>">Akhir »</a>
            <?php endif; ?>
        </div>
    </div>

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
    const motivasi = document.querySelectorAll(".motivasi");
    let index = 0;
    setInterval(() => {
        motivasi[index].classList.remove("active");
        index = (index + 1) % motivasi.length;
        motivasi[index].classList.add("active");
    }, 6000);

    // Tombol ke atas muncul setelah scroll ke bawah
    const toTop = document.getElementById("toTop");
    window.addEventListener("scroll", () => {
        toTop.style.display = (window.scrollY > 300) ? "block" : "none";
    });
    toTop.addEventListener("click", () => {
        window.scrollTo({ top: 0, behavior: "smooth" });
    });
</script>
</body>
</html>
