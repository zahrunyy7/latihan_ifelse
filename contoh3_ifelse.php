<?php
$user_is_logged_in = true;
$user_role = "admin";

// Expression 1: Memeriksa apakah pengguna sudah login
if ($user_is_logged_in) {
    echo "Pengguna telah berhasil login. ✅<br>";
    
    // Expression 2: Memeriksa apakah peran pengguna adalah "admin"
    if ($user_role == "admin") {
        echo "Selamat datang, Administrator! Anda memiliki akses penuh. 👑<br>";
    }
} else {
    echo "Mohon login untuk melanjutkan. 🔒<br>";
}
?>