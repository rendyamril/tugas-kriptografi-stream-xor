<?php
include 'koneksi.php';
include 'xor_cipher.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM data_rahasia WHERE id = $id");
$row = mysqli_fetch_assoc($result);

// Dekripsi data lama untuk ditampilkan di form edit
$nama_lama  = decryptStreamXOR($row['nama_terenkripsi']);
$pesan_lama = decryptStreamXOR($row['pesan_terenkripsi']);

// PROSES UPDATE
if (isset($_POST['update'])) {
    $nama_baru  = encryptStreamXOR($_POST['nama']);
    $pesan_baru = encryptStreamXOR($_POST['pesan']);

    mysqli_query($conn, "UPDATE data_rahasia SET nama_terenkripsi='$nama_baru', pesan_terenkripsi='$pesan_baru' WHERE id=$id");
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Terenkripsi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f4f6f9; }
        .container { max-width: 600px; margin: auto; background: white; padding: 25px; border-radius: 8px; }
        input[type="text"], textarea { width: 100%; padding: 10px; margin: 8px 0 16px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #28a745; color: white; padding: 10px 18px; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Data (Re-Enkripsi Stream XOR)</h2>
    <form method="POST">
        <label>Nama Pengirim:</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($nama_lama) ?>" required>

        <label>Pesan Rahasia:</label>
        <textarea name="pesan" rows="3" required><?= htmlspecialchars($pesan_lama) ?></textarea>

        <button type="submit" name="update">Simpan Perubahan</button>
        <a href="index.php" style="margin-left: 10px;">Batal</a>
    </form>
</div>
</body>
</html>