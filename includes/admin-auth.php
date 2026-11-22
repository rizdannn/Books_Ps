<?php
// includes/admin-auth.php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
const ADMIN_USER = 'admin';
const ADMIN_HASH = '$2y$12$AKKgYfHtsG.RFwqKCwFc2.t4pv8jfAfw80JD2OTnHZQhpLGRekKGG';
function admin_sudah_login(): bool {
    return !empty($_SESSION['admin_login']);
}
// Panggil di baris pertama setiap halaman admin (selain login.php)
function wajib_login(): void {
    if (!admin_sudah_login()) {
        header('Location: login.php');
        exit;
    }
    // Admin sudah kembali ke dashboard -> hapus penanda "booking dari admin"
    unset($_SESSION['dari_admin']);
}

// True kalau booking ini dimulai dari halaman admin (tombol BOOKING di tersedia.php).
// Dipakai halaman pelanggan (booking.php, konfirmasi.php) untuk mengarahkan tombol
// kembali / selesai ke admin, bukan ke halaman pelanggan.
function kembali_ke_admin(): bool {
    return admin_sudah_login() && !empty($_SESSION['dari_admin']);
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}