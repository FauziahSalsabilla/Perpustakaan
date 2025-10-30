<?php
session_start();
include "koneksi.php";

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Proses simpan user
if (isset($_POST['simpan'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // hash password
    $role     = mysqli_real_escape_string($conn, $_POST['role']);
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $kelas    = mysqli_real_escape_string($conn, $_POST['kelas']);
    $gambar   = 'default.jpg'; // gambar default jika tidak diupload

    // Mulai transaksi agar data konsisten
    mysqli_begin_transaction($conn);
    try {
        // 1️⃣ Simpan ke tabel users
        $query_users = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
        if (!mysqli_query($conn, $query_users)) throw new Exception(mysqli_error($conn));

        $user_id = mysqli_insert_id($conn); // ambil ID user baru

        // 2️⃣ Simpan ke tabel profile
        $query_profile = "INSERT INTO profile (id_user, nama, kelas, gambar, role) 
                          VALUES ('$user_id', '$nama', '$kelas', '$gambar', '$role')";
        if (!mysqli_query($conn, $query_profile)) throw new Exception(mysqli_error($conn));

        mysqli_commit($conn);
        $_SESSION['message'] = "User dan profile berhasil ditambahkan ✅";
        header("Location: users.php");
        exit;

    } catch (Exception $e) {
        mysqli_rollback($conn);
        $error = "Gagal menambahkan user ❌: " . $e->getMessage();
    }
}
?>
