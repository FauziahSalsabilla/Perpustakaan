<?php
session_start();
include "koneksi.php";
// Cek tombol submit
if(isset($_POST['simpan'])) {

    $judul      = mysqli_real_escape_string($conn, $_POST['judul']);
    $pengarang  = mysqli_real_escape_string($conn, $_POST['pengarang']);
    $penerbit   = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun      = (int)$_POST['tahun'];
    $quantity   = (int)$_POST['quantity'];
    $id_kategori = (int)$_POST['id_kategori'];
    $deskripsi  = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    // Proses upload gambar
    $gambar = "";
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0){
        $file_name = $_FILES['gambar']['name'];
        $file_tmp  = $_FILES['gambar']['tmp_name'];
        $target_dir = "buku/"; // pastikan folder 'buku/' sudah ada di server
        $gambar = time() . "_" . basename($file_name);
        move_uploaded_file($file_tmp, $target_dir . $gambar);
    }

    // Simpan ke database
    $sql = "INSERT INTO buku (judul, pengarang, penerbit, tahun, quantity, gambar, id_kategori, deskripsi)
            VALUES ('$judul', '$pengarang', '$penerbit', $tahun, $quantity, '$gambar', $id_kategori, '$deskripsi')";

    if(mysqli_query($conn, $sql)){
        // Jika berhasil, redirect ke halaman buku
        header("Location: buku.php?status=success");
        exit;
    } else {
        echo "Terjadi kesalahan: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
