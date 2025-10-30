<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📚 Sistem Perpustakaan Digital</title>

    <!-- Font & Styles -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0; padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            background-color: #5a80b1;
            color: #fff;
            scroll-behavior: smooth;
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 60px;
            background-color: #2c3e59;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            position: sticky; top: 0; z-index: 1000;
        }
        .logo { display: flex; align-items: center; gap: 10px; }
        .logo img { height: 70px; }
        .title { font-weight: 600; font-size: 14px; }
        .subtitle { font-size: 12px; opacity: 0.9; }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-size: 14px;
            transition: 0.3s;
        }
        nav a:hover, nav a.active {
            background-color: rgba(255,255,255,0.2);
            border-radius: 5px;
            padding: 6px 12px;
        }

        main {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px;
        }
        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            margin-bottom: 60px;
        }
        .text-content { max-width: 50%; }
        .text-content h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .subheading { font-size: 18px; margin-bottom: 20px; color: #f2f2f2; }

        .motivasi {
            background: rgba(255,255,255,0.15);
            padding: 20px 25px;
            border-radius: 15px;
            font-size: 16px;
            line-height: 1.7;
            color: #f9f9f9;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            max-width: 600px;
            transition: opacity 1s ease;
            opacity: 0;
        }
        .motivasi.active { opacity: 1; }
        .hero-image img { width: 600px; }

        .best-seller, .pinjaman {
            width: 100%;
            margin-top: 40px;
        }
        .best-seller h2, .pinjaman h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 32px;
            color: #f2f2f2;
        }

        .best-seller-container, .pinjaman-container {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }

        .book-item {
            position: relative;
            width: 200px;
            height: 280px;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: #fff;
        }
        .book-item:hover { transform: translateY(-10px); box-shadow: 0 12px 20px rgba(0,0,0,0.4); }
        .book-item img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease; }
        .book-item:hover img { transform: scale(1.05); }

        .book-overlay {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.8));
            color: white;
            padding: 15px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .book-item:hover .book-overlay { opacity: 1; }
        .book-title { font-weight: 600; font-size: 16px; }
        .book-author { font-size: 14px; opacity: 0.9; }
        .book-badge {
            position: absolute; top: 10px; left: 10px;
            background-color: #f1c40f;
            color: #000; padding: 5px 10px;
            border-radius: 20px; font-weight: 600; font-size: 14px;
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

<body id="top">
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
        <a href="login.php">🔑 Login</a>
    </nav>
</header>

<main>
    <section class="hero">
        <div class="text-content">
            <h1>📖 Buku untuk Semua</h1>
            <p class="subheading">Akses di mana pun, kapan pun — Yuk mulai membaca hari ini! 🌟</p>

            <div class="motivasi active">
                💬 "Membaca bukan hanya menambah pengetahuan, tapi juga memperluas imajinasi ✨,
                membuka jendela dunia 🌍, dan menumbuhkan kebijaksanaan di setiap halaman."
            </div>
            <div class="motivasi">
                🌱 "Perpustakaan digital adalah taman ilmu — setiap buku menyimpan ribuan makna 📘,
                dan setiap pembaca menanam benih pengetahuan untuk masa depan."
            </div>
            <div class="motivasi">
                🔥 "Luangkan waktu untuk membaca hari ini, karena satu bab kecil 📖
                bisa jadi langkah besar menuju masa depan yang cerah 🌞 dan penuh inspirasi!"
            </div>
        </div>

        <div class="hero-image">
            <img src="gambar/depan.png" alt="Ilustrasi Buku">
        </div>
    </section>

    <!-- Buku Terpopuler -->
    <section class="best-seller">
        <h2>🏆 Buku Terpopuler Minggu Ini</h2>
        <div class="best-seller-container">
            <?php
           $host = "sql109.infinityfree.com";
$user = "if0_40262976";
$pass = "HoufRNvuGdlc6im";
$db   = "if0_40262976_perpus";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) die("Koneksi gagal: " . mysqli_connect_error());


            $query = "
                SELECT b.id, b.judul, b.pengarang, b.gambar, COUNT(p.buku_id) AS jumlah_pinjam
                FROM buku b
                LEFT JOIN pinjam p ON b.id = p.buku_id
                GROUP BY b.id
                ORDER BY jumlah_pinjam DESC
                LIMIT 3
            ";
            $result = mysqli_query($conn, $query);
            if (mysqli_num_rows($result) > 0) {
                $counter = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    $gambar_path = empty($row['gambar']) ? "gambar/default-book.jpg"
                        : ((strpos($row['gambar'], "/") !== false || preg_match('#^https?://#i', $row['gambar']))
                            ? $row['gambar'] : "buku/" . $row['gambar']);
                    echo "
                    <a href='buku1.php?id=" . urlencode($row['id']) . "' class='book-item'>
                        <div class='book-badge'>#{$counter}</div>
                        <img src='" . htmlspecialchars($gambar_path, ENT_QUOTES) . "' alt='Cover Buku'>
                        <div class='book-overlay'>
                            <div class='book-title'>" . htmlspecialchars($row['judul'], ENT_QUOTES) . "</div>
                            <div class='book-author'>" . htmlspecialchars($row['pengarang'], ENT_QUOTES) . "</div>
                        </div>
                    </a>";
                    $counter++;
                }
            } else {
                echo "<p>Tidak ada data buku terpopuler 📉</p>";
            }
            ?>
        </div>
    </section>

    <!-- Buku yang Sedang Dipinjam -->
    <section class="pinjaman">
        <h2>📖 Buku yang Sedang Dipinjam</h2>
        <div class="pinjaman-container">
            <?php
            $query_pinjaman = "
                SELECT p.id, u.username, b.judul, b.pengarang, b.gambar,
                       p.tanggal_pinjam, p.tanggal_kembali, p.keterangan, p.status
                FROM pinjam p
                JOIN buku b ON p.buku_id = b.id
                JOIN users u ON p.user_id = u.id
                WHERE p.status = 'dipinjam'
                ORDER BY p.tanggal_pinjam DESC
                LIMIT 6
            ";
            $result_pinjaman = mysqli_query($conn, $query_pinjaman);
            if (mysqli_num_rows($result_pinjaman) > 0) {
                while ($row = mysqli_fetch_assoc($result_pinjaman)) {
                    $gambar_path = empty($row['gambar']) ? "gambar/default-book.jpg"
                        : ((strpos($row['gambar'], "/") !== false || preg_match('#^https?://#i', $row['gambar']))
                            ? $row['gambar'] : "buku/" . $row['gambar']);
                    echo "
                    <div class='book-item'>
                        <img src='" . htmlspecialchars($gambar_path, ENT_QUOTES) . "' alt='Cover Buku'>
                        <div class='book-overlay'>
                            <div class='book-title'>" . htmlspecialchars($row['judul'], ENT_QUOTES) . "</div>
                            <div class='book-author'>✍️ " . htmlspecialchars($row['pengarang'], ENT_QUOTES) . "</div>
                            <p><strong>👤 Peminjam:</strong> " . htmlspecialchars($row['username'], ENT_QUOTES) . "</p>
                            <p><strong>📅 Pinjam:</strong> " . htmlspecialchars($row['tanggal_pinjam']) . "</p>
                            <p><strong>⏰ Kembali:</strong> " . htmlspecialchars($row['tanggal_kembali']) . "</p>
                            <p><strong>Status:</strong>
                                <span style='color:#f1c40f; font-weight:600;'>📕 " . htmlspecialchars($row['status']) . "</span>
                            </p>
                            <p style='font-size:13px; color:#ddd;'><em>💭 " . htmlspecialchars($row['keterangan']) . "</em></p>
                        </div>
                    </div>";
                }
            } else {
                echo "<p style='color:white;'>✨ Tidak ada buku yang sedang dipinjam saat ini.</p>";
            }
            ?>
        </div>
    </section>
</main>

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
