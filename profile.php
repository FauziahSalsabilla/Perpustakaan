<?php
include 'koneksi.php';
session_start();

$id_user = 11; // contoh ID user
$query = $conn->query("SELECT * FROM profile WHERE id = $id_user");
$data = $query->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Pengguna - Sistem Perpustakaan</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
 	 background-color: #5a80b1;      
        color: #333;
      margin: 0;
      padding: 0;
    }

    /* === NAVBAR === */
    header {
      background-color: #24344d;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 40px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.3);
      flex-wrap: wrap;
      color: #fff;
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .logo img {
      height: 45px;
      border-radius: 8px;
    }

    .logo-text h1 {
      font-size: 18px;
      color: #f4f7fc;
      margin: 0;
      font-weight: 600;
    }

    .logo-text p {
      margin: 0;
      font-size: 13px;
      color: #a3b2cf;
    }

    nav {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    nav a {
      text-decoration: none;
      color: #fff;
      padding: 8px 15px;
      border-radius: 8px;
      font-weight: 500;
      transition: background 0.3s;
    }

    nav a:hover {
      background-color: rgba(255,255,255,0.1);
    }

    .user-info {
      background-color: rgba(255,255,255,0.1);
      border-radius: 20px;
      padding: 8px 15px;
      color: #f4f7fc;
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: 500;
    }

    .role-badge {
      background-color: #f1c40f;
      color: #000;
      border-radius: 15px;
      padding: 2px 8px;
      font-size: 12px;
      font-weight: 600;
    }

    .logout {
      background-color: #e74c3c;
      color: #fff;
      border-radius: 8px;
      padding: 8px 15px;
      text-decoration: none;
      font-weight: 600;
      transition: background 0.3s;
    }

    .logout:hover {
      background-color: #c0392b;
    }

    /* === PROFIL === */
    .profile-container {
      background-color: #34486b;
      border-radius: 20px;
      padding: 40px;
      width: 350px;
      text-align: center;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
      margin: 80px auto;
      color: #fff;
    }

    .profile-image {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      border: 4px solid #ffcc00;
      object-fit: cover;
      margin-bottom: 15px;
    }

    .profile-name {
      font-size: 22px;
      font-weight: 600;
      margin-bottom: 10px;
      color: #ffcc00;
    }

    hr {
      border: none;
      height: 1px;
      background-color: #50607e;
      margin: 20px 0;
    }

    .info {
      text-align: left;
      margin-left: 20px;
    }

    .info p {
      margin: 8px 0;
      font-size: 15px;
    }

    .info span {
      font-weight: 600;
      color: #ffcc00;
    }

    /* === FOOTER === */
    footer {
      background-color: #2c3e59;
      color: #ddd;
      padding: 40px 60px 15px 60px;
      margin-top: 60px;
      border-top: 1px solid rgba(255,255,255,0.2);
      position: relative;
    }

    .footer-content {
      display: flex;
      align-items: flex-start;
      gap: 15px;
      text-align: left;
    }

    .footer-content img {
      height: 55px;
      border-radius: 8px;
    }

    .footer-text {
      line-height: 1.6;
      font-size: 14px;
    }

    .footer-text p {
      margin: 0;
    }

    .copyright {
      text-align: center;
      font-size: 13px;
      color: #aaa;
      margin-top: 20px;
      border-top: 0.5px solid rgba(255,255,255,0.1);
      padding-top: 10px;
    }

    /* === RESPONSIVE === */
    @media (max-width: 768px) {
      header {
        flex-direction: column;
        text-align: center;
        gap: 10px;
      }
      nav {
        justify-content: center;
        flex-wrap: wrap;
      }
      .footer-content {
        flex-direction: column;
        align-items: center;
        text-align: center;
      }
      .profile-container {
        width: 85%;
        padding: 25px;
      }
    }
  </style>
</head>
<body>

<!-- === NAVBAR === -->
<header>
  <div class="logo">
    <img src="gambar/perpus.png" alt="Logo">
    <div class="logo-text">
      <h1>📘 Sistem Informasi</h1>
      <p>Perpustakaan Digital 💻</p>
    </div>
  </div>

  <nav>
    <a href="dashboard.php">🏠 Home</a>
    <a href="buku.php">📚 Buku</a>
    <div class="user-info">
      Halo, <?php echo htmlspecialchars($data['nama']); ?>
      <span class="role-badge"><?php echo ucfirst($data['role']); ?></span>
    </div>
    <a href="logout.php" class="logout">Logout</a>
  </nav>
</header>

<!-- === PROFIL USER === -->
<div class="profile-container">
  <img src="uploads/<?php echo $data['gambar']; ?>" alt="Foto Profil" class="profile-image">
  <div class="profile-name"><?php echo htmlspecialchars($data['nama']); ?></div>
  <hr>
  <div class="info">
    <p><span>ID User:</span> <?php echo htmlspecialchars($data['id']); ?></p>
    <p><span>Nama:</span> <?php echo htmlspecialchars($data['nama']); ?></p>
    <p><span>Kelas:</span> <?php echo htmlspecialchars($data['kelas']); ?></p>
    <p><span>Password:</span> <?php echo htmlspecialchars($data['password']); ?></p>
    <p><span>Role:</span> <?php echo ucfirst($data['role']); ?></p>
  </div>
</div>

<!-- === FOOTER === -->
<footer>
  <div class="footer-content">
    <img src="gambar/logo.jpeg" alt="Logo">
    <div class="footer-text">
      <p><strong>📘 SMK PERINTIS</strong></p>
      <p>Badan Standar, Kurikulum, dan Asesmen Pendidikan.<br>
         Kementerian Pendidikan Dasar dan Menengah 🎓</p>
    </div>
  </div>

  <div class="copyright">
    © 2025 Sistem Informasi Perpustakaan Digital 📚
  </div>
</footer>

</body>
</html>
