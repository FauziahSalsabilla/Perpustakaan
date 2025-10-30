<?php
session_start();
require_once 'koneksi.php';

// Cek login
if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Ambil data user dari tabel users
$username = $_SESSION['username'];
$stmt = $conn->prepare("SELECT id, username, role FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($id, $username, $role);
$stmt->fetch();
$stmt->close();

// Proses update
if(isset($_POST['update_profile'])) {
    $new_role = $_POST['role'];
    $new_password = $_POST['password'];

    if(!empty($new_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET role=?, password=? WHERE username=?");
        $stmt->bind_param("sss", $new_role, $hashed_password, $username);
    } else {
        $stmt = $conn->prepare("UPDATE users SET role=? WHERE username=?");
        $stmt->bind_param("ss", $new_role, $username);
    }

    if($stmt->execute()) {
        $message = "Profil berhasil diperbarui!";
        $role = $new_role; // update role agar langsung terlihat di form
    } else {
        $message = "Gagal memperbarui profil.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #4a6fa5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .edit-box {
            background-color: #2c3e50;
            padding: 30px;
            border-radius: 10px;
            color: #fff;
            width: 300px;
        }
        .edit-box h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .edit-box label {
            display: block;
            margin-top: 10px;
            font-weight: 600;
        }
        .edit-box input, .edit-box select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 5px;
            border: none;
        }
        .btn-container {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
        }
        .btn-save {
            background-color: #f1c40f;
            color: #000;
            padding: 10px;
            width: 48%;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-back {
            background-color: #3498db;
            color: #fff;
            padding: 10px;
            width: 48%;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
            line-height: 24px;
        }
        p.message {
            text-align: center;
            margin-bottom: 10px;
            color: #2ecc71;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="edit-box">
        <h2>✏️ Edit Profil</h2>
        <?php if(isset($message)) echo "<p class='message'>" . htmlspecialchars($message) . "</p>"; ?>
        <form method="POST">
            <label>Username:</label>
            <input type="text" value="<?= htmlspecialchars($username) ?>" disabled>

            <label>Role:</label>
            <select name="role" required>
                <option value="Siswa" <?= $role == 'Siswa' ? 'selected' : '' ?>>Siswa</option>
                <option value="Admin" <?= $role == 'Admin' ? 'selected' : '' ?>>Admin</option>
            </select>

            <label>Password (kosongkan jika tidak diubah):</label>
            <input type="password" name="password" placeholder="Masukkan password baru">

            <div class="btn-container">
                <button type="submit" name="update_profile" class="btn-save">💾 Simpan Perubahan</button>
                <a href="dashboard.php" class="btn-back">⬅ Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>
