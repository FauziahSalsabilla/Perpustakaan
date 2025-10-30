<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM profile WHERE id='$id'");
$user = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Profil</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
    background-color: #5a80b1;
    font-family: 'Poppins', sans-serif;
    color: white;
}
.container {
    max-width: 600px;
    margin: 50px auto;
    background-color: #2c3e59;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}
input, select {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 8px;
    border: none;
    font-size: 14px;
}
button {
    background-color: #f1c40f;
    color: black;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    padding: 10px 18px;
    cursor: pointer;
    margin-top: 10px;
}
button:hover { background-color: #e0b90c; }
img {
    width: 100px;
    border-radius: 10px;
    margin-bottom: 10px;
}
</style>
</head>
<body>

<div class="container">
    <h2>Edit Profil Pengguna</h2>
    <form action="proses_edit_profile.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $user['id'] ?>">
        
        <label>Nama:</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($user['nama']) ?>" required>
        
        <label>Kelas:</label>
        <input type="text" name="kelas" value="<?= htmlspecialchars($user['kelas']) ?>" required>
        
        <label>Password:</label>
        <input type="text" name="password" value="<?= htmlspecialchars($user['password']) ?>" required>
        
        <label>Role:</label>
        <select name="role">
            <option value="admin" <?= $user['role']=='admin'?'selected':''; ?>>Admin</option>
            <option value="user" <?= $user['role']=='user'?'selected':''; ?>>User</option>
        </select>
        
        <label>Foto Sekarang:</label><br>
        <img src="uploads/<?= htmlspecialchars($user['gambar']) ?>" alt="Foto Profil"><br>
        
        <label>Ganti Foto (opsional):</label>
        <input type="file" name="gambar" accept=".jpg,.jpeg,.png">
        
        <button type="submit">💾 Simpan Perubahan</button>
    </form>
</div>

</body>
</html>
