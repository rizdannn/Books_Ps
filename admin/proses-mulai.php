<?php
// admin/proses-mulai.php - tombol "MULAI SEKARANG" di admin/tersedia.php
// Membuat sesi yang jam mulainya JAM SEKARANG (walk-in). Setelah tersimpan,
// bilik otomatis tampil di halaman Dipakai dan hilang dari Tersedia.
require __DIR__ . '/../includes/admin-auth.php';
wajib_login();
require_once __DIR__ . '/../includes/koneksi.php';
require_once __DIR__ . '/../includes/fungsi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tersedia.php');
    exit;
}

function kembaliKeTersedia(string $error): void {
    header('Location: tersedia.php?error=' . $error);
    exit;
}

// ---------- 1. Periksa isian ----------
if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) kembaliKeTersedia('csrf');

$namaBilik = trim($_POST['bilik'] ?? '');
$nama      = trim($_POST['nama'] ?? '');
$durasi    = (int) ($_POST['durasi'] ?? 0);

if (mb_strlen($nama) > 60)      kembaliKeTersedia('nama');
if ($nama === '')               $nama = 'Walk-in';          // nama pelanggan opsional
if ($durasi < 1 || $durasi > 4) kembaliKeTersedia('durasi');

$mulai   = (int) date('G');                                  // mulai = jam sekarang (WIB)
$selesai = $mulai + $durasi;
if ($mulai < JAM_BUKA || $selesai > JAM_TUTUP) kembaliKeTersedia('jam');

$tanggal = date('Y-m-d');

// ---------- 2. Simpan (satu transaksi, bilik dikunci supaya tidak bentrok) ----------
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

    // Bentrok kalau jamnya tumpang tindih dengan reservasi lain di bilik yang sama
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

    // Kode unik, contoh: BPS-20261121-A3F9C1
    $cek = $pdo->prepare('SELECT 1 FROM reservasi WHERE kode = :kode');
    do {
        $kode = 'BPS-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $cek->execute([':kode' => $kode]);
    } while ($cek->fetch());

    $total = (int) $bilik['tarif'] * $durasi;                // total dihitung server

    // kolom hp wajib diisi di database, walk-in tanpa nomor diisi "-"
    $st = $pdo->prepare(
        'INSERT INTO reservasi (kode, bilik_id, nama, hp, tanggal, jam_mulai, jam_selesai, durasi, total)
         VALUES (:kode, :bilik, :nama, :hp, :tgl, :mulai, :selesai, :durasi, :total)'
    );
    $st->execute([
        ':kode' => $kode, ':bilik' => $bilik['id'], ':nama' => $nama, ':hp' => '-',
        ':tgl' => $tanggal, ':mulai' => $mulai, ':selesai' => $selesai,
        ':durasi' => $durasi, ':total' => $total,
    ]);

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('Mulai sekarang gagal: ' . $e->getMessage());
    kembaliKeTersedia('server');
}

header('Location: dipakai.php');
exit;