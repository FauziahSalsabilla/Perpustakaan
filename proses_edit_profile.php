<?php
session_start();
include "koneksi.php";

$id = $_POST['id'];
$nama = $_POST['nama'];
$kelas = $_POST['kelas'];
$password = $_POST['password'];
$role = $_POST['role'];

// Ambil data lama
$q = mysqli_query($conn, "SELECT gambar FROM profile WHERE id='$id'");
$dataLama = mysqli_fetch_assoc($q);
$gambarLama = $dataLama['gambar'];

if ($_FILES['gambar']['name']) {
    $gambarBaru = uniqid() . "_" . $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $folder = "uploads/" . $gambarBaru;

    if (move_uploaded_file($tmp, $folder)) {
        if (file_exists("uploads/" . $gambarLama) && $gambarLama != $gambarBaru) {
            unlink("uploads/" . $gambarLama);
        }
    } else {
        $_SESSION['message'] = "❌ Gagal upload gambar.";
        header("Location: profile.php");
        exit;
    }
} else {
    $gambarBaru = $gambarLama;
}

// Update ke database
$query = "UPDATE profile SET nama='$nama', kelas='$kelas', password='$password', role='$role', gambar='$gambarBaru' WHERE id='$id'";

if (mysqli_query($conn, $query)) {
    $_SESSION['message'] = "✅ Data berhasil diperbarui!";
} else {
    $_SESSION['message'] = "❌ Gagal memperbarui data: " . mysqli_error($conn);
}

header("Location: profile.php");
exit;
?>
