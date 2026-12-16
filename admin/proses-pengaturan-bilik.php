<?php
// admin/proses-pengaturan-bilik.php - Update tarif bilik dan/atau deskripsi game dari modal dashboard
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

$bilik_id    = (int) ($_POST['bilik_id'] ?? 0);
$tarif       = (int) ($_POST['tarif'] ?? 0);
$game_id     = (int) ($_POST['game_id'] ?? 0);
$info_pemain = trim($_POST['info_pemain'] ?? '');
$deskripsi   = trim($_POST['deskripsi'] ?? '');

if ($bilik_id <= 0 || $tarif < 1000) {
    kembaliKeBeranda('error=bilik');
}

if ($game_id > 0) {
    if ($info_pemain === '' || mb_strlen($info_pemain) > 80 || $deskripsi === '') {
        kembaliKeBeranda('error=game');
    }
}

$pdo = db();
try {
    $pdo->beginTransaction();

    $stBilik = $pdo->prepare('UPDATE bilik SET tarif = :tarif WHERE id = :id');
    $stBilik->execute([':tarif' => $tarif, ':id' => $bilik_id]);
    if ($stBilik->rowCount() < 1) {
        // Pastikan bilik memang ada (rowCount bisa 0 jika tarif sama persis)
        $cek = $pdo->prepare('SELECT 1 FROM bilik WHERE id = :id');
        $cek->execute([':id' => $bilik_id]);
        if (!$cek->fetch()) {
            $pdo->rollBack();
            kembaliKeBeranda('error=bilik');
        }
    }

    if ($game_id > 0) {
        $stGame = $pdo->prepare(
            'UPDATE game SET info_pemain = :info_pemain, deskripsi = :deskripsi WHERE id = :id'
        );
        $stGame->execute([
            ':info_pemain' => $info_pemain,
            ':deskripsi'   => $deskripsi,
            ':id'          => $game_id,
        ]);
    }

    $pdo->commit();
    kembaliKeBeranda($game_id > 0 ? 'info=sukses' : 'info=tarif');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('Pengaturan bilik/game gagal: ' . $e->getMessage());
    kembaliKeBeranda('error=server');
}
