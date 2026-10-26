<?php
$page_title     = "Tiket Reservasi";
$tombol_kembali = "booking.php";      // panah kiri: kembali ke form booking (data bilik dibawa JavaScript)
include __DIR__ . '/includes/header.php';
?>

        <!--
            Isi tiket diambil dari alamat (dikirim oleh form booking.php), contoh:
            konfirmasi.php?bilik=Bilik+01&konsol=ps4&nama=Budi&tanggal=2026-10-14&jam=14.00&durasi=2&selesai=16.00&total=20000
            Kalau halaman dibuka langsung, isi bawaan di bawah ini yang tampil.
        -->
        <div class="tiket-halaman" id="halaman-konfirmasi">

            <!-- ===== Tanda berhasil ===== -->
            <div class="sukses">
                <div class="sukses-cincin">
                    <div class="sukses-bulat">
                        <span class="sukses-cek"><img src="<?php echo $base; ?>assets/img/cek-biru.svg" alt="" width="20" height="20"></span>
                    </div>
                </div>
                <p class="chip-terverifikasi"><span class="titik" aria-hidden="true"></span>Reservasi Terverifikasi</p>
                <h1>BOOKING BERHASIL!</h1>
                <p class="sukses-teks">Bilik sudah dipesen untukmu. Silakan datang sesuai jadwal &amp; bersiap have fun!</p>
            </div>

            <!-- ===== Tiket ===== -->
            <section class="kartu tiket">

                <div class="tiket-atas">
                    <div class="tiket-judul">
                        <h2 class="label-kode">Kode Unik Reservasi</h2>
                        <span class="kupon">
                            <img src="<?php echo $base; ?>assets/img/kupon.svg" alt="" width="16" height="16">
                            Kupon Booth
                        </span>
                    </div>

                    <div class="kotak-kode">
                        <span class="kode-teks"><span class="pagar">#</span><span id="kode-reservasi">BPS-20261014-0000</span></span>
                        <button type="button" class="btn-salin" id="btn-salin">
                            <img src="<?php echo $base; ?>assets/img/salin.svg" alt="" width="16" height="16">
                            <span id="teks-salin">Salin</span>
                        </button>
                    </div>
                </div>

                <!-- garis putus-putus dengan lekukan di kiri dan kanan -->
                <div class="tiket-garis" aria-hidden="true"></div>

                <div class="tiket-bawah">
                    <div class="tiket-judul">
                        <h2 class="judul-detail">Detail Booking</h2>
                        <span class="chip-stasiun">
                            <img src="<?php echo $base; ?>assets/img/gamepad-abu.svg" alt="" width="14" height="14">
                            Neo PS Station
                        </span>
                    </div>

                    <div class="baris-detail">
                        <span class="detail-label"><img src="<?php echo $base; ?>assets/img/pintu.svg" alt="" width="18" height="18">Bilik</span>
                        <strong id="tiket-bilik">Bilik 01</strong>
                    </div>
                    <div class="baris-detail">
                        <span class="detail-label"><img src="<?php echo $base; ?>assets/img/gamepad-abu.svg" alt="" width="18" height="18">Konsol</span>
                        <strong id="tiket-konsol">PS 4 Slim (2 Stick)</strong>
                    </div>
                    <div class="baris-detail">
                        <span class="detail-label"><img src="<?php echo $base; ?>assets/img/kalender.svg" alt="" width="18" height="18">Tanggal</span>
                        <strong id="tiket-tanggal">14-10-2026</strong>
                    </div>
                    <div class="baris-detail">
                        <span class="detail-label"><img src="<?php echo $base; ?>assets/img/jam-abu.svg" alt="" width="18" height="18">Jam Main</span>
                        <strong id="tiket-jam">14.00 - 16.00 WIB</strong>
                    </div>
                    <div class="baris-detail">
                        <span class="detail-label"><img src="<?php echo $base; ?>assets/img/timer.svg" alt="" width="18" height="18">Durasi Main</span>
                        <strong class="biru" id="tiket-durasi">2 Jam</strong>
                    </div>
                    <div class="baris-detail">
                        <span class="detail-label"><img src="<?php echo $base; ?>assets/img/orang.svg" alt="" width="18" height="18">Atas Nama</span>
                        <strong id="tiket-nama">Pelanggan Setia</strong>
                    </div>

                    <div class="kotak-total">
                        <div>
                            <p class="total-label">Total Biaya Rental</p>
                            <p class="total-bayar">Bayar di Tempat (Kasir)</p>
                        </div>
                        <p class="total-angka-tiket" id="tiket-total">Rp 20.000</p>
                    </div>
                </div>
            </section>

            <!-- ===== Peringatan ===== -->
            <div class="kotak-penting">
                <span class="penting-ikon"><img src="<?php echo $base; ?>assets/img/peringatan.svg" alt="" width="18" height="18"></span>
                <div>
                    <p class="penting-judul">PENTING: JANGAN LUPA DI-SS!</p>
                    <p class="penting-teks">Simpan layar ini sekarang karena sistem tidak menyimpan riwayat struk digital tamu. Tunjukkan tangkapan layar ini langsung ke kasir rental.</p>
                </div>
            </div>

            <!-- ===== Tombol ===== -->
            <div class="aksi-tiket">
                <a class="btn-selesai" href="<?php echo $base; ?>index.php">
                    <img src="<?php echo $base; ?>assets/img/cek-putih.svg" alt="" width="18" height="18">
                    Konfirmasi &amp; Selesai
                </a>

                <div class="aksi-dua">
                    <button type="button" class="btn-sekunder" id="btn-cetak">
                        <img src="<?php echo $base; ?>assets/img/kamera.svg" alt="" width="18" height="18">
                        Simpan Struk
                    </button>
                    <a class="btn-sekunder teal" id="btn-chat" href="https://wa.me/" target="_blank" rel="noopener noreferrer">
                        <img src="<?php echo $base; ?>assets/img/pesan.svg" alt="" width="18" height="18">
                        Chat Admin
                    </a>
                </div>
            </div>

        </div>

<?php include __DIR__ . '/includes/footer.php'; ?>