<?php
session_start();
include "koneksi.php";

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$role     = $_SESSION['role'] ?? '';

// 🔹 Proses hapus data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $hapus = mysqli_query($conn, "DELETE FROM profile WHERE id='$id'");
    if ($hapus) {
        $_SESSION['message'] = "Data berhasil dihapus ✅";
    } else {
        $_SESSION['message'] = "Gagal menghapus data ❌";
    }
    header("Location: users.php");
    exit;
}

// 🔹 Ambil semua data dari tabel profile
$query = "SELECT * FROM profile ORDER BY id ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Profil Pengguna - Perpustakaan Digital</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
    background-color: #5a80b1;
    color: white;
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
}
header {
    background-color: #2c3e59;
    padding: 15px 50px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
header .logo {
    display: flex;
    align-items: center;
    gap: 12px;
}
header img {
    height: 45px;
    border-radius: 6px;
}
header a {
    color: white;
    text-decoration: none;
    font-weight: 600;
    margin: 0 8px;
}
header a:hover {
    color: #f1c40f;
}
.main-content {
    max-width: 1000px;
    margin: 50px auto;
    background-color: #2c3e59;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}
h2 {
    text-align: center;
    color: #f1c40f;
}
table {
    width: 100%;
    border-collapse: collapse;
    color: white;
    margin-top: 20px;
}
th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid rgba(255,255,255,0.2);
}
th {
    background-color: #3b4d6a;
}
td img {
    width: 50px;
    height: 50px;
    border-radius: 8px;
    object-fit: cover;
}
.action-buttons {
    display: flex;
    justify-content: center;
    gap: 8px;
}
.btn {
    padding: 6px 12px;
    border: none;
    border-radius: 6px;
    color: white;
    cursor: pointer;
    font-size: 13px;
    text-decoration: none;
    transition: 0.3s;
}
.btn-edit { background-color: #f39c12; }
.btn-edit:hover { background-color: #d68910; }
.btn-delete { background-color: #e74c3c; }
.btn-delete:hover { background-color: #c0392b; }
.btn-role { background-color: #3498db; }
.btn-role:hover { background-color: #2980b9; }

.message {
    background-color: #27ae60;
    color: white;
    padding: 12px;
    border-radius: 6px;
    text-align: center;
    margin-bottom: 20px;
    font-weight: 600;
}
footer {
    background-color: #2c3e59;
    color: white;
    padding: 30px 60px;
    margin-top: 50px;
}
footer img {
    height: 55px;
    border-radius: 8px;
}
footer hr {
    margin: 20px 0;
    border: 0.5px solid rgba(255,255,255,0.1);
}
footer .copyright {
    text-align: center;
    font-size: 13px;
    color: #ddd;
}
</style>
</head>
<body>

<header>
    <div class="logo">
        <img src="gambar/perpus.png" alt="Logo">
        <div>
            <p>📘 Sistem Informasi</p>
            <p>Perpustakaan Digital 💻</p>
        </div>
    </div>
    <nav>
        <a href="dashboard.php">🏠 Home</a>
        <a href="buku.php">📚 Buku</a>
        <a href="manage-books.php">📖 Kelola Buku</a>
        <a href="logout.php">🚪 Logout</a>
    </nav>
</header>

<div class="main-content">
    <h2>📋 Daftar Profile Pengguna</h2>

    <?php if(isset($_SESSION['message'])): ?>
        <div class="message"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
    <?php endif; ?>
    
    <a href="tambah_user.php" class="btn btn-save" style="margin-bottom:15px; display:inline-block;">➕ Tambah User</a>


    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Gambar</th>
            <th>Role</th>
            <th>Password</th>
            <th>Aksi</th>
        </tr>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= htmlspecialchars($row['nama']); ?></td>
                <td><?= htmlspecialchars($row['kelas']); ?></td>
                <td>
                    <?php 
                        $path = "uploads/" . htmlspecialchars($row['gambar']);
                        if (!empty($row['gambar']) && file_exists($path)): 
                    ?>
                        <img src="<?= $path; ?>" alt="Foto Profil" style="width:60px; height:60px; border-radius:10px; object-fit:cover;">
                    <?php else: ?>
                        <span style="color:#ccc;">Tidak ada gambar</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['role']); ?></td>
                <td><?= htmlspecialchars($row['password']); ?></td>
                <td>
                    <div class="action-buttons">
                        <a href="edit_user.php?id=<?= $row['id']; ?>" class="btn btn-edit">✏️ Edit</a>
                        <a href="users.php?hapus=<?= $row['id']; ?>" class="btn btn-delete"
                           onclick="return confirm('Yakin ingin menghapus data ini?')">🗑️ Hapus</a>
                        <a href="update_user.php?id=<?= $row['id']; ?>" class="btn btn-role">🔄 Ubah Role</a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7">Tidak ada data pengguna</td></tr>
        <?php endif; ?>
    </table>
</div>

<footer>
    <div style="display:flex; align-items:flex-start; gap:15px;">
        <img src="gambar/logo.jpeg" alt="Logo">
        <div>
            <p><strong>📘 SMK PERINTIS</strong></p>
            <p>Badan Standar, Kurikulum, dan Asesmen Pendidikan.<br>
            Kementerian Pendidikan Dasar dan Menengah. 🎓</p>
        </div>
    </div>
    <hr>
    <div class="copyright">
        © 2025 Sistem Informasi Perpustakaan Digital 📚
    </div>
</footer>

</body>
</html>
