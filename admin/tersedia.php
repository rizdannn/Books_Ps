<?php
require __DIR__ . '/../includes/admin-auth.php';
wajib_login();
require_once __DIR__ . '/../includes/koneksi.php';
require_once __DIR__ . '/../includes/fungsi.php';

$page_title = "Bilik Tersedia";
$nav_aktif  = "tersedia";
$auto_refresh = 30;   // muat ulang otomatis tiap 30 detik (butuh baris meta di admin-header.php)
include __DIR__ . '/../includes/admin-header.php';

// Data dari database: bilik yang SAAT INI tidak sedang dipakai
$bilik_tersedia = [];
foreach (ambilBilik(db()) as $b) {
    if (statusBilik($b) === 'dipakai') continue;
    $info = infoBilik($b);
    $bilik_tersedia[] = [
        'nama'   => namaPendek($b['nama']),
        'kode'   => $b['nama'],                     // contoh "Bilik 01" (dipakai di link booking)
        'konsol' => $b['konsol'],
        'tarif'  => (int) $b['tarif'],
        'stik'   => $info['stik'],
        'jumlah' => $info['jumlah'],
        'tag'    => $info['tag'],
        'berikut' => $b['jadwal'] ? kodeJam($b['jadwal'][0][0]) : '',   // jam booking berikutnya (kalau ada)
    ];
}

$jumlah    = count($bilik_tersedia);
$tarif_min = $bilik_tersedia ? min(array_column($bilik_tersedia, 'tarif')) : 0;
?>

        <!-- ===== Judul halaman ===== -->
        <section class="adm-judul">
            <p class="adm-chip-live"><span class="adm-titik-live" aria-hidden="true"></span>LIVE STATION MONITOR</p>
            <h1>Bilik Tersedia</h1>
            <p class="adm-judul-teks">Kelola dan pilih bilik santai yang siap dimainkan langsung oleh pelanggan.</p>
        </section>

        <!-- ===== Filter konsol ===== -->
        <nav class="adm-filter" aria-label="Filter konsol">
            <button type="button" class="aktif" data-filter="semua">Semua PS</button>
            <button type="button" data-filter="ps4">PS 4</button>
            <button type="button" data-filter="ps5">PS 5</button>
        </nav>

        <!-- ===== Ringkasan ===== -->
        <section class="adm-ringkas" aria-label="Ringkasan">
            <div class="adm-ringkas-item">
                <span class="adm-ringkas-ikon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="6" width="20" height="12" rx="2"/><path d="M6 12h.01M10 12h.01M14 12h4"/></svg>
                </span>
                <div>
                    <p class="adm-label-kecil">Siap Dipakai</p>
                    <p class="adm-ringkas-nilai" id="jumlah-siap"><?php echo $jumlah; ?> Booth</p>
                </div>
            </div>
            <div class="adm-ringkas-item">
                <span class="adm-ringkas-ikon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                </span>
                <div>
                    <p class="adm-label-kecil">Tarif Mulai</p>
                    <p class="adm-ringkas-nilai"><?php echo $tarif_min / 1000; ?>k<span class="adm-per-jam">/jam</span></p>
                </div>
            </div>
        </section>

        <!-- ===== Daftar bilik tersedia ===== -->
        <section class="adm-daftar" aria-label="Daftar bilik tersedia">
            <?php foreach ($bilik_tersedia as $b): ?>
            <article class="adm-kartu" data-konsol="<?php echo $b['konsol']; ?>">
                <div class="adm-kartu-isi">
                    <span class="adm-kartu-ikon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="6" y1="12" x2="10" y2="12"/><line x1="8" y1="10" x2="8" y2="14"/><circle cx="15" cy="13" r="1"/><circle cx="18" cy="11" r="1"/><path d="M17.3 5H6.7a4 4 0 0 0-3.9 3.2l-1.5 7A3 3 0 0 0 4.2 19a3 3 0 0 0 2.4-1.2L8 16h8l1.4 1.8a3 3 0 0 0 2.4 1.2 3 3 0 0 0 2.9-3.8l-1.5-7A4 4 0 0 0 17.3 5z"/></svg>
                    </span>
                    <div class="adm-kartu-info">
                        <h2 class="adm-kartu-nama">
                            <?php echo htmlspecialchars($b['nama']); ?> – <?php echo strtoupper($b['konsol']); ?>
                            <?php if ($b['tag'] !== ''): ?><span class="adm-tag"><?php echo htmlspecialchars($b['tag']); ?></span><?php endif; ?>
                        </h2>
                        <p class="adm-kartu-status"><span class="adm-titik" aria-hidden="true"></span>Ready to play<?php if ($b['berikut'] !== ''): ?> · booking <?php echo $b['berikut']; ?><?php endif; ?></p>
                    </div>
                    <div class="adm-kartu-kanan">
                        <span class="adm-kartu-stik"><?php echo htmlspecialchars($b['stik']); ?> x<?php echo $b['jumlah']; ?></span>
                        <span class="adm-kartu-tarif">Rp <?php echo $b['tarif'] / 1000; ?>k</span>
                    </div>
                </div>
                <a class="adm-btn-booking"
                   href="<?php echo $base; ?>booking.php?bilik=<?php echo urlencode($b['kode']); ?>&amp;konsol=<?php echo $b['konsol']; ?>&amp;tarif=<?php echo $b['tarif']; ?>">
                    BOOKING
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </article>
            <?php endforeach; ?>

            <p class="adm-kosong" id="adm-kosong"<?php echo $bilik_tersedia ? ' hidden' : ''; ?>>Tidak ada bilik tersedia untuk kategori ini.</p>
        </section>

<?php include __DIR__ . '/../includes/admin-nav.php'; ?>