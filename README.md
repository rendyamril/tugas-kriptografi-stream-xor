# Tugas Sesi 6: Implementasi Kriptografi Simetris (Stream XOR) pada CRUD MySQL

Aplikasi berbasis web (PHP & MySQL) yang mensimulasikan proses **Create, Read, Update, dan Delete (CRUD)** dengan mengamankan data menggunakan algoritma kriptografi simetris **Stream XOR**.

## Cara Kerja Stream XOR dalam Aplikasi Ini
1. **Enkripsi (Create & Update):** Data input (*plaintext*) diproses karakter demi karakter menggunakan operasi logika bitwise XOR (`^`) terhadap kunci rahasia (`SECRET_KEY`) yang diulang sepanjang teks. Hasil biner XOR kemudian di-encode menggunakan **Base64** agar aman disimpan ke dalam kolom `TEXT` di MySQL tanpa merusak karakter.
2. **Dekripsi (Read):** Data acak (*ciphertext*) yang diambil dari MySQL di-decode dari Base64, lalu dikenakan operasi XOR (`^`) kembali dengan kunci rahasia yang sama untuk mengembalikan teks ke bentuk aslinya.

## Struktur File
- `koneksi.php`: Konfigurasi koneksi ke database MySQL.
- `xor_cipher.php`: Fungsi utama enkripsi dan dekripsi algoritma Stream XOR.
- `index.php`: Halaman utama untuk menambah data (Create) dan menampilkan hasil dekripsi beserta perbandingan ciphertext (Read).
- `edit.php`: Halaman untuk mengubah dan mengenkripsi ulang data (Update).
- `hapus.php`: Script untuk menghapus data dari database (Delete).
- `db_kriptografi_xor.sql`: File dump database MySQL beserta contoh data terenkripsi.

## Panduan Menjalankan Aplikasi
1. Pastikan **XAMPP** (Apache & MySQL) sudah terpasang dan berjalan (*Start*).
2. Salin folder proyek ini ke dalam direktori `C:\xampp\htdocs\`.
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`), buat database baru dengan nama `db_kriptografi_xor`.
4. Pilih database `db_kriptografi_xor`, buka tab **Import**, pilih file `db_kriptografi_xor.sql` yang ada di repository ini, lalu klik **Go**.
5. Buka browser dan akses `http://localhost/tugas-stream-xor/`.
