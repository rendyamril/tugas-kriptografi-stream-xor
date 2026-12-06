<?php
// Kunci rahasia untuk Stream XOR (bebas diubah, tapi harus sama untuk enkripsi & dekripsi)
define('SECRET_KEY', 'UNSIA_KRIPTO_2026');

// Fungsi Enkripsi Stream XOR
function encryptStreamXOR($plaintext, $key = SECRET_KEY) {
    $output = '';
    $keyLen = strlen($key);
    
    // Proses XOR karakter demi karakter (Stream)
    for ($i = 0; $i < strlen($plaintext); $i++) {
        // Operator '^' adalah operator bitwise XOR di PHP
        $output .= $plaintext[$i] ^ $key[$i % $keyLen];
    }
    
    // Ubah ke Base64 agar karakter simbol hasil XOR aman disimpan di MySQL
    return base64_encode($output);
}

// Fungsi Dekripsi Stream XOR
function decryptStreamXOR($ciphertext, $key = SECRET_KEY) {
    // Kembalikan dari Base64 ke biner asli
    $decoded = base64_decode($ciphertext);
    $output = '';
    $keyLen = strlen($key);
    
    // Lakukan operasi XOR ulang dengan kunci yang sama untuk mengembalikan pesan asli
    for ($i = 0; $i < strlen($decoded); $i++) {
        $output .= $decoded[$i] ^ $key[$i % $keyLen];
    }
    
    return $output;
}
?>