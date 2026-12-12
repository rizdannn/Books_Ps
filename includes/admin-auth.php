<?php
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
function wajib_login(): void {
    if (!admin_sudah_login()) {
        header('Location: login.php');
        exit;
    }
    unset($_SESSION['dari_admin']);
}

function cek_admin(): void {
    wajib_login();
}

function kembali_ke_admin(): bool {
    return admin_sudah_login() && !empty($_SESSION['dari_admin']);
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}