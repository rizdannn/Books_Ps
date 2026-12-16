<?php
// includes/fungsi.php - fungsi bantu (dipakai semua halaman pelanggan)

const JAM_BUKA  = 0;    // rental buka 24 jam (00.00)
const JAM_TUTUP = 24;   // rental tutup 24.00

const LABEL_KONSOL = ['ps4' => 'PS 4', 'ps5' => 'PS 5 Pro'];

const DESKRIPSI_BILIK_DEFAULT = 'Bilik privat ber-AC dengan sofa gaming ergonomis empuk, pencahayaan ambient room LED yang bisa disesuaikan, dan audio jernih. Cocok untuk main santai maupun mabar kompetitif tanpa gangguan.';

function h($teks): string {
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function kodeJam(int $jam): string {                 // 9 -> "09.00"
    return str_pad((string) $jam, 2, '0', STR_PAD_LEFT) . '.00';
}

function formatRupiah(int $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

/**
 * Ambil daftar bilik beserta status SAAT INI (berdasarkan reservasi hari ini).
 *   $konsol : 'ps4' / 'ps5' / null (semua)
 *   $nama   : nama bilik (mis. "Bilik 03") / null (semua)
 * Tiap bilik punya:
 *   jadwal            = jam terisi hari ini yang belum selesai, contoh [[14,16],[18,20]]
 *   dipakai_sekarang  = true kalau jam sekarang masuk salah satu jadwal
 */
function ambilBilik(PDO $pdo, ?string $konsol = null, ?string $nama = null): array {
    $kondisi = [];
    $param   = [];
    if ($konsol !== null) { $kondisi[] = 'konsol = :konsol'; $param[':konsol'] = $konsol; }
    if ($nama !== null)   { $kondisi[] = 'nama = :nama';     $param[':nama']   = $nama; }
    $where = $kondisi ? ' WHERE ' . implode(' AND ', $kondisi) : '';

    try {
        $st = $pdo->prepare('SELECT id, nama, konsol, tarif, deskripsi FROM bilik' . $where . ' ORDER BY nama');
        $st->execute($param);
        $daftar = $st->fetchAll();
    } catch (Throwable $e) {
        // Fallback jika kolom deskripsi belum dimigrasi
        $st = $pdo->prepare('SELECT id, nama, konsol, tarif, NULL AS deskripsi FROM bilik' . $where . ' ORDER BY nama');
        $st->execute($param);
        $daftar = $st->fetchAll();
    }
    if (!$daftar) return [];

    $jamSekarang = (int) date('G');
    $st = $pdo->prepare(
        "SELECT bilik_id, jam_mulai, jam_selesai FROM reservasi
         WHERE tanggal = :tgl AND status = 'dipesan' AND jam_selesai > :jam
         ORDER BY jam_mulai"
    );
    $st->execute([':tgl' => date('Y-m-d'), ':jam' => $jamSekarang]);

    $jadwal = [];
    foreach ($st->fetchAll() as $r) {
        $jadwal[(int) $r['bilik_id']][] = [(int) $r['jam_mulai'], (int) $r['jam_selesai']];
    }

    foreach ($daftar as &$b) {
        $b['jadwal'] = $jadwal[(int) $b['id']] ?? [];
        $b['dipakai_sekarang'] = false;
        foreach ($b['jadwal'] as [$mulai, $selesai]) {
            if ($mulai <= $jamSekarang && $jamSekarang < $selesai) {
                $b['dipakai_sekarang'] = true;
            }
        }
    }
    unset($b);

    return $daftar;
}

// Semua jam yang sudah dipesan untuk satu bilik hari ini: [[mulai, selesai], ...]
function ambilTerisiHariIni(PDO $pdo, int $bilikId): array {
    $st = $pdo->prepare(
        "SELECT jam_mulai, jam_selesai FROM reservasi
         WHERE bilik_id = :id AND tanggal = :tgl AND status = 'dipesan'
         ORDER BY jam_mulai"
    );
    $st->execute([':id' => $bilikId, ':tgl' => date('Y-m-d')]);
    $hasil = [];
    foreach ($st->fetchAll() as $r) {
        $hasil[] = [(int) $r['jam_mulai'], (int) $r['jam_selesai']];
    }
    return $hasil;
}

// Teks jadwal terisi, contoh: "14.00-16.00, 18.00-20.00"
function teksJadwal(array $jadwal): string {
    $bagian = [];
    foreach ($jadwal as [$mulai, $selesai]) {
        $bagian[] = kodeJam($mulai) . '–' . kodeJam($selesai);
    }
    return implode(', ', $bagian);
}

// =====================================================================
// FUNGSI TAMBAHAN UNTUK HALAMAN ADMIN
// Status bilik dihitung dari tabel reservasi (sama dengan halaman pelanggan):
//   dipakai  = jam sekarang masuk ke jadwal sebuah reservasi
//   dipesan  = sedang tidak dipakai, tapi masih ada reservasi nanti hari ini
//   tersedia = tidak ada reservasi tersisa hari ini
// =====================================================================

const NAMA_STIK = ['ps4' => 'DualShock 4', 'ps5' => 'DualSense'];

// Info tambahan bilik yang belum ada di database (jumlah stik dan label khusus)
const INFO_BILIK = [
    'Bilik 03' => ['jumlah' => 2, 'tag' => '4K HDR'],
    'Bilik 06' => ['jumlah' => 4, 'tag' => 'Sofa VIP'],
];

function infoBilik(array $b): array {
    $x = INFO_BILIK[$b['nama']] ?? [];
    return [
        'stik'   => NAMA_STIK[$b['konsol']] ?? '',
        'jumlah' => $x['jumlah'] ?? 2,
        'tag'    => $x['tag'] ?? '',
    ];
}

// Durasi terpanjang (jam, maks 4) yang bisa dimulai SEKARANG di bilik ini.
// 0 = tidak bisa: bilik sedang dipakai, di luar jam buka, atau booking berikutnya terlalu dekat.
// $b = satu baris hasil ambilBilik()
function maksDurasiSekarang(array $b): int {
    $jam = (int) date('G');
    if ($b['dipakai_sekarang'] || $jam < JAM_BUKA || $jam >= JAM_TUTUP) return 0;
    $batas = JAM_TUTUP - $jam;
    if ($b['jadwal']) $batas = min($batas, $b['jadwal'][0][0] - $jam);   // jangan menabrak booking berikutnya
    return max(0, min(4, $batas));
}

// "Bilik 03" -> "Bilik 3" (tampilan admin)
function namaPendek(string $nama): string {
    return preg_replace_callback('/\d+/', fn($m) => (string) (int) $m[0], $nama);
}

// $b = satu baris hasil ambilBilik()
function statusBilik(array $b): string {
    if ($b['dipakai_sekarang']) return 'dipakai';
    return $b['jadwal'] ? 'dipesan' : 'tersedia';
}

function menitSekarang(): int {
    return (int) date('G') * 60 + (int) date('i');
}

// Semua reservasi hari ini yang belum selesai (sedang berjalan + akan datang), urut jam mulai
function ambilSesiHariIni(PDO $pdo): array {
    $st = $pdo->prepare(
        "SELECT r.kode, r.nama AS pelanggan, r.jam_mulai, r.jam_selesai, r.durasi,
                b.nama AS bilik, b.konsol
         FROM reservasi r
         JOIN bilik b ON b.id = r.bilik_id
         WHERE r.tanggal = :tgl AND r.status = 'dipesan' AND r.jam_selesai > :jam
         ORDER BY r.jam_mulai, b.nama"
    );
    $st->execute([':tgl' => date('Y-m-d'), ':jam' => (int) date('G')]);
    $hasil = [];
    foreach ($st->fetchAll() as $r) {
        $r['jam_mulai']   = (int) $r['jam_mulai'];
        $r['jam_selesai'] = (int) $r['jam_selesai'];
        $r['durasi']      = (int) $r['durasi'];
        $hasil[] = $r;
    }
    return $hasil;
}

/**
 * Ambil daftar game dari database, opsional filter konsol ('ps4' / 'ps5' / null).
 * Diurutkan dengan game spotlight (is_featured) terlebih dahulu, lalu urutan ASC, id ASC.
 */
function ambilDaftarGame(?string $konsol = null): array {
    $pdo = db();
    $sql = 'SELECT id, judul, konsol, is_featured, info_pemain, deskripsi, gambar, gambar_banner, urutan FROM game';
    $param = [];

    if ($konsol === 'ps4' || $konsol === 'ps5') {
        $sql .= ' WHERE konsol = :konsol';
        $param[':konsol'] = $konsol;
    }
    $sql .= ' ORDER BY is_featured DESC, urutan ASC, id ASC';

    try {
        $st = $pdo->prepare($sql);
        $st->execute($param);
        return $st->fetchAll();
    } catch (Throwable $e) {
        error_log('ambilDaftarGame gagal: ' . $e->getMessage());
        return [];
    }
}