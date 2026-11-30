<?php
// admin/kelola.php - kelola satu sesi yang sedang berjalan: tambah waktu / hentikan sesi
require __DIR__ . '/../includes/admin-auth.php';
wajib_login();
require_once __DIR__ . '/../includes/koneksi.php';
require_once __DIR__ . '/../includes/fungsi.php';

$kode = trim($_GET['kode'] ?? '');
$pdo  = db();

$st = $pdo->prepare(
    "SELECT r.id, r.kode, r.bilik_id, r.nama AS pelanggan, r.jam_mulai, r.jam_selesai, r.durasi, r.total,
            b.nama AS bilik, b.konsol, b.tarif
     FROM reservasi r JOIN bilik b ON b.id = r.bilik_id
     WHERE r.kode = :kode AND r.tanggal = :tgl AND r.status = 'dipesan'"
);
$st->execute([':kode' => $kode, ':tgl' => date('Y-m-d')]);
$s = $st->fetch();

$jamNow = (int) date('G');
// hanya sesi yang SEDANG berjalan yang bisa dikelola
if (!$s || (int) $s['jam_mulai'] > $jamNow || (int) $s['jam_selesai'] <= $jamNow) {
    header('Location: dipakai.php?error=tidakada');
    exit;
}
$mulai   = (int) $s['jam_mulai'];
$selesai = (int) $s['jam_selesai'];
$durasi  = (int) $s['durasi'];
$tarif   = (int) $s['tarif'];

// Maksimal jam yang bisa ditambah: sampai jam tutup, sebelum booking berikutnya, dan total durasi maks 14 jam
$batas = JAM_TUTUP;
$st = $pdo->prepare(
    "SELECT MIN(jam_mulai) FROM reservasi
     WHERE bilik_id = :id AND tanggal = :tgl AND status = 'dipesan' AND id <> :rid AND jam_mulai >= :selesai"
);
$st->execute([':id' => $s['bilik_id'], ':tgl' => date('Y-m-d'), ':rid' => $s['id'], ':selesai' => $selesai]);
$berikut = $st->fetchColumn();
if ($berikut !== null && $berikut !== false) $batas = min($batas, (int) $berikut);
$maks_tambah = max(0, min($batas - $selesai, 14 - $durasi, 4));   // tombol pilihan dibatasi 4 jam sekali tambah

$sisa_menit = max(0, $selesai * 60 - menitSekarang());
$sisa_teks  = $sisa_menit >= 60 ? floor($sisa_menit / 60) . 'j ' . ($sisa_menit % 60) . 'm' : $sisa_menit . 'm';

// Perkiraan biaya kalau dihentikan sekarang (dibulatkan ke atas per jam, minimal 1 jam)
$pakai_jam   = max(1, min($durasi, ceil((menitSekarang() - $mulai * 60) / 60)));
$biaya_henti = $pakai_jam * $tarif;

$pesan_error = [
    'csrf'    => 'Sesi form sudah kedaluwarsa. Muat ulang halaman lalu coba lagi.',
    'jam'     => 'Jumlah jam tidak valid.',
    'tutup'   => 'Waktu tidak bisa ditambah melewati jam tutup.',
    'bentrok' => 'Waktu tidak bisa ditambah: bilik ini sudah dibooking pada jam berikutnya.',
    'maks'    => 'Total durasi satu sesi maksimal 14 jam.',
    'server'  => 'Terjadi gangguan. Coba lagi sebentar lagi.',
];
$error = $pesan_error[$_GET['error'] ?? ''] ?? null;

$page_title = "Kelola " . namaPendek($s['bilik']);
$nav_aktif  = "dipakai";
$body_class = "adm-dipakai adm-kelola";
include __DIR__ . '/../includes/admin-header.php';
?>

        <section class="adm-judul">
            <p class="adm-chip-live"><span class="adm-titik-live" aria-hidden="true"></span>KELOLA SESI</p>
            <h1><?php echo h(namaPendek($s['bilik'])); ?> – <?php echo strtoupper(h($s['konsol'])); ?></h1>
            <p class="adm-judul-teks">Pelanggan: <?php echo h($s['pelanggan']); ?> · Kode <?php echo h($s['kode']); ?></p>
        </section>

        <?php if ($error): ?><div class="kotak-error" role="alert"><?php echo h($error); ?></div><?php endif; ?>

        <section class="adm-kartu adm-kelola-info" aria-label="Info sesi">
            <div class="adm-kelola-sisa<?php echo $sisa_menit <= 10 ? ' mendesak' : ''; ?>">
                <span class="adm-label-kecil">Sisa waktu</span>
                <strong id="sisa-waktu" data-selesai="<?php echo $selesai * 60; ?>"><?php echo $sisa_teks; ?></strong>
            </div>
            <dl class="adm-kelola-rincian">
                <div><dt>Jam sesi</dt><dd><?php echo kodeJam($mulai); ?> – <?php echo kodeJam($selesai); ?></dd></div>
                <div><dt>Durasi</dt><dd><?php echo $durasi; ?> jam</dd></div>
                <div><dt>Tarif</dt><dd><?php echo formatRupiah($tarif); ?>/jam</dd></div>
                <div><dt>Total sekarang</dt><dd><?php echo formatRupiah((int) $s['total']); ?></dd></div>
            </dl>
        </section>

        <!-- ===== Tambah waktu ===== -->
        <section class="adm-kartu adm-kelola-aksi" aria-label="Tambah waktu">
            <h2>Tambah Waktu</h2>
            <?php if ($maks_tambah < 1): ?>
            <p class="adm-mulai-info">Waktu tidak bisa ditambah (sudah jam tutup atau ada booking di jam berikutnya).</p>
            <?php else: ?>
            <form action="proses-kelola.php" method="post" class="adm-kelola-form">
                <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
                <input type="hidden" name="kode" value="<?php echo h($s['kode']); ?>">
                <input type="hidden" name="aksi" value="tambah">
                <select class="adm-pilih-durasi" name="jam" aria-label="Tambah berapa jam">
                    <?php for ($j = 1; $j <= $maks_tambah; $j++): ?>
                    <option value="<?php echo $j; ?>">+ <?php echo $j; ?> Jam (<?php echo formatRupiah($j * $tarif); ?>)</option>
                    <?php endfor; ?>
                </select>
                <button type="submit" class="adm-btn-booking">TAMBAH WAKTU</button>
            </form>
            <?php endif; ?>
        </section>

        <!-- ===== Hentikan sesi ===== -->
        <section class="adm-kartu adm-kelola-aksi" aria-label="Hentikan sesi">
            <h2>Hentikan Sesi</h2>
            <p class="adm-mulai-info">Sesi berhenti sekarang dan bilik langsung tersedia lagi. Tagihan dihitung <?php echo $pakai_jam; ?> jam = <strong><?php echo formatRupiah($biaya_henti); ?></strong> (dibulatkan ke atas per jam).</p>
            <form action="proses-kelola.php" method="post" class="adm-kelola-form"
                  onsubmit="return confirm('Hentikan sesi <?php echo h(namaPendek($s['bilik'])); ?> sekarang?');">
                <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
                <input type="hidden" name="kode" value="<?php echo h($s['kode']); ?>">
                <input type="hidden" name="aksi" value="hentikan">
                <button type="submit" class="adm-btn-henti">HENTIKAN SESI</button>
            </form>
        </section>

        <a class="adm-kelola-kembali" href="dipakai.php">← Kembali ke Bilik Terpakai</a>

        <script>
        // hitung mundur sisa waktu tiap detik (tampilan saja; waktu asli tetap dari server)
        (function () {
            var el = document.getElementById('sisa-waktu');
            if (!el) return;
            var akhir = parseInt(el.dataset.selesai, 10);
            function tick() {
                var n = new Date(), now = n.getHours() * 60 + n.getMinutes() + n.getSeconds() / 60;
                var m = Math.max(0, Math.ceil(akhir - now));
                el.textContent = m >= 60 ? Math.floor(m / 60) + 'j ' + (m % 60) + 'm' : m + 'm';
            }
            tick(); setInterval(tick, 1000);
        })();
        </script>

<?php include __DIR__ . '/../includes/admin-nav.php'; ?>