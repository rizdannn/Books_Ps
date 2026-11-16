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
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}