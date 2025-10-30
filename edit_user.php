<?php
session_start();
require_once 'koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: users.php");
    exit;
}

$id = $_GET['id'];

// Ambil data user berdasarkan ID
$stmt = $pdo->prepare("SELECT * FROM profile WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    echo "Data tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Profil</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
    background: #5a80b1;
    color: white;
    font-family: 'Poppins', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
form {
    background: #2c3e59;
    padding: 30px;
    border-radius: 15px;
    width: 400px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
}
input, select {
    width: 100%;
    padding: 10px;
    margin-top: 8px;
    border: none;
    border-radius: 6px;
    font-family: 'Poppins', sans-serif;
}
button {
    background: #f1c40f;
    border: none;
    padding: 10px 15px;
    border-radius: 6px;
    color: black;
    font-weight: bold;
    cursor: pointer;
    margin-top: 10px;
}
button:hover {
    background: #d4ac0d;
}
a {
    color: #f1c40f;
    text-decoration: none;
    font-weight: bold;
}
</style>
</head>
<body>

<form action="update_profile.php" method="POST">
    <h2 style="text-align:center;">✏️ Edit Profil</h2>

    <input type="hidden" name="id" value="<?= $row['id'] ?>">

    <label>Nama:</label>
    <input type="text" name="nama" value="<?= htmlspecialchars($row['nama']) ?>" required>

    <label>Kelas:</label>
    <input type="text" name="kelas" value="<?= htmlspecialchars($row['kelas']) ?>" required>

    <label>Role:</label>
    <select name="role" required>
        <option value="siswa" <?= $row['role']=='siswa'?'selected':'' ?>>Siswa</option>
        <option value="admin" <?= $row['role']=='admin'?'selected':'' ?>>Admin</option>
    </select>

    <label>Password (kosongkan jika tidak diubah):</label>
    <input type="text" name="password" placeholder="Masukkan password baru">

    <button type="submit">💾 Simpan Perubahan</button>
    <a href="users.php">⬅️ Kembali</a>
</form>

</body>
</html>
