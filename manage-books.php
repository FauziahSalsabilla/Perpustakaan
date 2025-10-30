<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Buku - Perpustakaan Digital</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #5a80b1;
        color: #fff;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
        padding: 20px;
    }

    .form-container {
        background-color: #2c3e59;
        padding: 30px 40px;
        border-radius: 15px;
        width: 100%;
        max-width: 500px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.4);
    }

    .form-container h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #f1c40f;
    }

    label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
        font-size: 14px;
    }

    input[type="text"],
    input[type="number"],
    textarea,
    input[type="file"] {
        width: 100%;
        padding: 10px 12px;
        margin-bottom: 15px;
        border-radius: 8px;
        border: none;
        outline: none;
        font-size: 14px;
    }

    textarea {
        resize: vertical;
    }

    .button-group {
        display: flex;
        gap: 15px;
        margin-top: 10px;
    }

    .btn {
        flex: 1;
        padding: 12px 0;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s ease;
        text-align: center;
        text-decoration: none;
        color: #000;
    }

    .btn-back {
        background-color: #bdc3c7;
    }
    .btn-back:hover {
        background-color: #95a5a6;
    }

    .btn-save {
        background-color: #f1c40f;
    }
    .btn-save:hover {
        background-color: #e0b90f;
    }

    @media (max-width: 480px) {
        .form-container {
            padding: 20px;
        }
        .button-group {
            flex-direction: column;
        }
    }
</style>
</head>
<body>

<div class="form-container">
    <h2>Tambah Buku Baru</h2>
    <form action="simpan_buku.php" method="post" enctype="multipart/form-data">
        <label>Judul Buku:</label>
        <input type="text" name="judul" placeholder="Masukkan judul buku" required>

        <label>Pengarang:</label>
        <input type="text" name="pengarang" placeholder="Masukkan nama pengarang" required>

        <label>Penerbit:</label>
        <input type="text" name="penerbit" placeholder="Masukkan penerbit buku" required>

        <label>Tahun:</label>
        <input type="number" name="tahun" placeholder="Masukkan tahun terbit" required>

        <label>Jumlah:</label>
        <input type="number" name="quantity" placeholder="Masukkan jumlah stok" required>

        <label>Gambar Cover:</label>
        <input type="file" name="gambar" accept="image/*">

        <label>Kategori ID:</label>
        <input type="number" name="id_kategori" placeholder="Masukkan ID kategori" required>

        <label>Deskripsi:</label>
        <textarea name="deskripsi" rows="4" placeholder="Masukkan deskripsi buku" required></textarea>

        <!-- Tombol Kembali & Simpan dalam satu baris -->
        <div class="button-group">
            <a href="dashboard.php" class="btn btn-back">← Kembali</a>
            <button type="submit" name="simpan" class="btn btn-save">Simpan Buku</button>
        </div>
    </form>
</div>

</body>
</html>
