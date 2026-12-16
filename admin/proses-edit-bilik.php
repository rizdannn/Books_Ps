<?php
// admin/proses-edit-bilik.php - Update tarif dan deskripsi bilik dari modal dashboard
require __DIR__ . '/../includes/admin-auth.php';
cek_admin();
require_once __DIR__ . '/../includes/koneksi.php';
require_once __DIR__ . '/../includes/fungsi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

function kembaliKeBeranda(string $query): void {
    header('Location: index.php?' . $query);
    exit;
}

if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
    kembaliKeBeranda('error=csrf');
}

$bilik_id  = (int) ($_POST['bilik_id'] ?? 0);
$tarif     = (int) ($_POST['tarif'] ?? 0);
$deskripsi = trim($_POST['deskripsi'] ?? '');

if ($bilik_id <= 0 || $tarif < 1000) {
    kembaliKeBeranda('error=bilik');
}

if ($deskripsi === '') {
    kembaliKeBeranda('error=desk');
}

$pdo = db();
try {
    $cek = $pdo->prepare('SELECT 1 FROM bilik WHERE id = :id');
    $cek->execute([':id' => $bilik_id]);
    if (!$cek->fetch()) {
        kembaliKeBeranda('error=bilik');
    }

    $st = $pdo->prepare('UPDATE bilik SET tarif = :tarif, deskripsi = :deskripsi WHERE id = :id');
    $st->execute([
        ':tarif'     => $tarif,
        ':deskripsi' => $deskripsi,
        ':id'        => $bilik_id,
    ]);

    kembaliKeBeranda('info=sukses');
} catch (Throwable $e) {
    error_log('Edit bilik gagal: ' . $e->getMessage());
    kembaliKeBeranda('error=server');
}
