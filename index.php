<?php
include 'koneksi.php';
include 'xor_cipher.php';

// PROSES CREATE (Simpan Data Terenkripsi)
if (isset($_POST['simpan'])) {
    $nama_asli  = $_POST['nama'];
    $pesan_asli = $_POST['pesan'];

    // Enkripsi data sebelum masuk ke database
    $nama_cipher  = encryptStreamXOR($nama_asli);
    $pesan_cipher = encryptStreamXOR($pesan_asli);

    $query = "INSERT INTO data_rahasia (nama_terenkripsi, pesan_terenkripsi) VALUES ('$nama_cipher', '$pesan_cipher')";
    mysqli_query($conn, $query);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Kriptografi Stream XOR</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f4f8f5; }
        .container { max-width: 950px; margin: auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        h2 { color: #1b4332; margin-top: 0; }
        input[type="text"], textarea { width: 100%; padding: 10px; margin: 8px 0 16px 0; border: 1px solid #b7e4c7; border-radius: 4px; box-sizing: border-box; }
        input[type="text"]:focus, textarea:focus { outline: none; border-color: #2d6a4f; }
        button { background: #2d6a4f; color: white; padding: 10px 18px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background: #1b4332; }
        
        /* Tema Tabel Hijau Muda */
        table { width: 100%; border-collapse: collapse; margin-top: 25px; background-color: #f0fdf4; }
        th, td { border: 1px solid #bbf7d0; padding: 12px; text-align: left; font-size: 14px; vertical-align: middle; }
        th { background-color: #86efac; color: #14532d; font-weight: bold; }
        tbody tr:nth-child(even) { background-color: #dcfce7; }
        tbody tr:hover { background-color: #bbf7d0; transition: 0.2s; }
        
        .cipher { font-family: monospace; color: #15803d; background: rgba(255, 255, 255, 0.7); word-break: break-all; }
        
        /* Merapikan Tombol Aksi */
        .aksi-group { display: flex; gap: 8px; align-items: center; white-space: nowrap; }
        .btn-edit, .btn-hapus { 
            display: inline-block; 
            padding: 6px 12px; 
            text-decoration: none; 
            border-radius: 4px; 
            font-size: 13px; 
            font-weight: bold; 
            text-align: center;
        }
        .btn-edit { background: #facc15; color: #422006; }
        .btn-edit:hover { background: #eab308; }
        .btn-hapus { background: #ef4444; color: white; }
        .btn-hapus:hover { background: #dc2626; }
    </style>
</head>
<body>

<div class="container">
    <h2>Simulasi CRUD Kriptografi Simetris (Stream XOR)</h2>
    <p>Kunci Rahasia Aktif: <code><?= SECRET_KEY ?></code></p>

    <!-- FORM CREATE -->
    <form method="POST">
        <label>Nama Pengirim (Plaintext):</label>
        <input type="text" name="nama" required placeholder="Contoh: Mohammad Rendy Amril">

        <label>Pesan Rahasia (Plaintext):</label>
        <textarea name="pesan" rows="3" required placeholder="Masukkan pesan rahasia yang akan dienkripsi..."></textarea>

        <button type="submit" name="simpan">Enkripsi & Simpan ke MySQL</button>
    </form>

    <!-- TABEL READ -->
    <table>
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th>Nama (Hasil Dekripsi)</th>
                <th>Pesan (Hasil Dekripsi)</th>
                <th>Ciphertext di MySQL (Nama | Pesan)</th>
                <th style="width: 130px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $result = mysqli_query($conn, "SELECT * FROM data_rahasia ORDER BY id DESC");
            while ($row = mysqli_fetch_assoc($result)) :
                // PROSES READ (Dekripsi data dari MySQL agar terbaca)
                $nama_dekripsi  = decryptStreamXOR($row['nama_terenkripsi']);
                $pesan_dekripsi = decryptStreamXOR($row['pesan_terenkripsi']);
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><strong><?= htmlspecialchars($nama_dekripsi) ?></strong></td>
                <td><?= htmlspecialchars($pesan_dekripsi) ?></td>
                <td class="cipher">
                    Nama: <?= htmlspecialchars($row['nama_terenkripsi']) ?><br>
                    Pesan: <?= htmlspecialchars($row['pesan_terenkripsi']) ?>
                </td>
                <td>
                    <div class="aksi-group">
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn-hapus" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>