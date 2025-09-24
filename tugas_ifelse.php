<?php
// =============================================
// TUGAS: Contoh Penggunaan Percabangan / Logika di PHP
// =============================================

// 1. Login pengguna - memeriksa apakah username dan password benar.
// 2. Cek status nilai mahasiswa - menentukan apakah lulus, remedial, atau tidak lulus.
// 3. Validasi usia untuk akses fitur - misalnya hanya boleh masuk jika usia > 18 tahun.
// 4. Menentukan kategori diskon belanja - diskon berbeda tergantung total belanja.
// 5. Navigasi role pengguna - menampilkan halaman berbeda tergantung peran (admin/user).

echo "<h2>Contoh 1: Login Pengguna</h2>";
$username = "admin";
$password = "12345";

if ($username == "admin" && $password == "12345") {
    echo "Login berhasil! Selamat datang, Admin.";
} else {
    echo "Login gagal! Username atau password salah.";
}

echo "<hr>";

echo "<h2>Contoh 2: Cek Status Nilai Mahasiswa</h2>";
$nilai = 72;

if ($nilai >= 80) {
    echo "Status: Lulus dengan predikat A";
} elseif ($nilai >= 70) {
    echo "Status: Lulus dengan predikat B";
} elseif ($nilai >= 60) {
    echo "Status: Lulus dengan predikat C";
} else {
    echo "Status: Tidak lulus. Harus mengulang.";
}

echo "<hr>";

echo "<h2>Contoh 3: Validasi Usia untuk Akses Fitur</h2>";
$usia = 17;

if ($usia > 18) {
    echo "Akses diizinkan. Anda sudah cukup umur.";
} else {
    echo "Akses ditolak. Minimal usia 18 tahun.";
}

echo "<hr>";

echo "<h2>Contoh 4: Menentukan Kategori Diskon Belanja</h2>";
$totalBelanja = 250000;

if ($totalBelanja >= 500000) {
    echo "Total belanja: Rp$totalBelanja<br>";
    echo "Diskon 20% diberikan.";
} elseif ($totalBelanja >= 300000) {
    echo "Total belanja: Rp$totalBelanja<br>";
    echo "Diskon 10% diberikan.";
} elseif ($totalBelanja >= 100000) {
    echo "Total belanja: Rp$totalBelanja<br>";
    echo "Diskon 5% diberikan.";
} else {
    echo "Total belanja: Rp$totalBelanja<br>";
    echo "Maaf, tidak ada diskon.";
}

echo "<hr>";

echo "<h2>Contoh 5: Navigasi Role Pengguna</h2>";
$role = "user";

if ($role == "admin") {
    echo "Halo Admin, Anda bisa mengelola sistem.";
} elseif ($role == "user") {
    echo "Halo User, selamat menggunakan layanan kami.";
} else {
    echo "Peran tidak dikenali. Akses ditolak.";
}

echo "<hr>";
echo "<h3>-- Semua contoh percabangan selesai dieksekusi. --</h3>";
?>
