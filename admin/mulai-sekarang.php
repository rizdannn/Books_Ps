<?php
// admin/mulai-sekarang.php
// Kasir memulai sesi SEKARANG untuk pelanggan walk-in (datang langsung).
//   - Jam mulai = jam sekarang (dibulatkan ke bawah, tarif dihitung jam penuh)
//   - Bilik langsung tercatat "Dipakai" di admin dan "Tidak Tersedia" di halaman pelanggan
//   - Dicek ulang di server: harus dalam jam buka, tidak bentrok dengan reservasi lain
require __DIR__ . '/../includes/admin-auth.php';
wajib_login();
require_once __DIR__ . '/../includes/koneksi.php';
require_once __DIR__ . '/../includes/fungsi.php';

function kembaliKeTersedia(string $error): void {
    header('Location: tersedia.php?error=' . $error);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tersedia.php');
    exit;
}
if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
    kembaliKeTersedia('csrf');
}

// ---------- 1. Periksa isian ----------
$namaBilik = trim($_POST['bilik'] ?? '');
$durasi    = (int) ($_POST['durasi'] ?? 0);
$nama      = trim($_POST['nama'] ?? '');
if ($nama === '') $nama = 'Walk-in';
$nama = mb_substr($nama, 0, 60);

if ($durasi < 1 || $durasi > 4) kembaliKeTersedia('data');

$mulai   = (int) date('G');          // jam sekarang (WIB)
$selesai = $mulai + $durasi;
if ($mulai < JAM_BUKA || $selesai > JAM_TUTUP) kembaliKeTersedia('jam');

$tanggal = date('Y-m-d');

// ---------- 2. Simpan (satu transaksi, bilik dikunci supaya tidak ada tabrakan) ----------
$pdo = db();
try {
    $pdo->beginTransaction();

    $st = $pdo->prepare('SELECT id, tarif FROM bilik WHERE nama = :nama FOR UPDATE');
    $st->execute([':nama' => $namaBilik]);
    $bilik = $st->fetch();
    if (!$bilik) {
        $pdo->rollBack();
        kembaliKeTersedia('bilik');
    }

    $st = $pdo->prepare(
        "SELECT 1 FROM reservasi
         WHERE bilik_id = :id AND tanggal = :tgl AND status = 'dipesan'
           AND jam_mulai < :selesai AND jam_selesai > :mulai
         LIMIT 1"
    );
    $st->execute([':id' => $bilik['id'], ':tgl' => $tanggal, ':selesai' => $selesai, ':mulai' => $mulai]);
    if ($st->fetch()) {
        $pdo->rollBack();
        kembaliKeTersedia('bentrok');
    }

    $cek = $pdo->prepare('SELECT 1 FROM reservasi WHERE kode = :kode');
    do {
        $kode = 'BPS-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $cek->execute([':kode' => $kode]);
    } while ($cek->fetch());

    $total = (int) $bilik['tarif'] * $durasi;

    $st = $pdo->prepare(
        'INSERT INTO reservasi (kode, bilik_id, nama, hp, tanggal, jam_mulai, jam_selesai, durasi, total)
         VALUES (:kode, :bilik, :nama, :hp, :tgl, :mulai, :selesai, :durasi, :total)'
    );
    $st->execute([
        ':kode' => $kode, ':bilik' => $bilik['id'], ':nama' => $nama, ':hp' => '-',   // walk-in: tanpa nomor HP
        ':tgl' => $tanggal, ':mulai' => $mulai, ':selesai' => $selesai,
        ':durasi' => $durasi, ':total' => $total,
    ]);

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('Mulai sekarang gagal: ' . $e->getMessage());
    kembaliKeTersedia('server');
}

// Berhasil -> lihat di halaman Dipakai
header('Location: dipakai.php');
exit;