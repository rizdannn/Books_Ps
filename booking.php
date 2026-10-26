<?php
$page_title     = "Form Reservasi";
$tombol_kembali = "reservasi.php";      // tombol panah kiri (JavaScript menambahkan data bilik ke link ini)
include __DIR__ . '/includes/header.php';
?>

        <!--
            Form ini dikirim lewat GET ke konfirmasi.php (halaman berikutnya).
            Validasi dasar memakai atribut HTML: required, pattern, minlength.
        -->
        <form class="booking" id="form-booking" action="<?php echo $base; ?>konfirmasi.php" method="get">

            <!-- Data bilik yang dibawa ke halaman berikutnya (diisi JavaScript) -->
            <input type="hidden" name="bilik"   id="in-bilik">
            <input type="hidden" name="konsol"  id="in-konsol">
            <input type="hidden" name="tarif"   id="in-tarif">
            <input type="hidden" name="selesai" id="in-selesai">
            <input type="hidden" name="total"   id="in-total">

            <!-- ===== Ringkasan bilik ===== -->
            <section class="kartu">
                <div class="ringkas">
                    <span class="ringkas-ikon">
                        <img id="ringkas-gambar" src="<?php echo $base; ?>assets/img/controller-ps4.svg" alt="" width="26" height="26">
                    </span>
                    <div class="ringkas-isi">
                        <div class="ringkas-chip">
                            <span class="chip-kecil" id="ringkas-konsol">PLAYSTATION 4</span>
                            <span class="chip-kecil hijau"><span class="titik" aria-hidden="true"></span><span id="ringkas-bilik">Bilik 01</span></span>
                        </div>
                        <h2 class="ringkas-judul" id="ringkas-judul">Bilik 01 - Pro Console</h2>
                    </div>
                    <div class="ringkas-tarif">
                        <p class="label-kecil">Tarif Jam</p>
                        <strong id="ringkas-tarif">Rp 10.000</strong>
                    </div>
                </div>
                <p class="ringkas-deskripsi">Lengkapi data diri dan tentukan jadwal sewa rental Anda untuk mengunci bilik.</p>
            </section>

            <!-- ===== Informasi booking ===== -->
            <section class="kartu">
                <div class="judul-baris">
                    <h2 class="judul-kartu">
                        <span class="ikon-kotak"><img src="<?php echo $base; ?>assets/img/kontak.svg" alt="" width="18" height="18"></span>
                        Informasi Booking
                    </h2>
                    <span class="chip-langkah">Langkah 2 dari 3</span>
                </div>

                <!-- Nama -->
                <div class="field">
                    <div class="field-label">
                        <label for="nama">Nama Lengkap</label>
                        <span class="wajib">*Wajib</span>
                    </div>
                    <div class="input-ikon">
                        <img src="<?php echo $base; ?>assets/img/orang.svg" alt="" width="20" height="20">
                        <input type="text" id="nama" name="nama" required minlength="3" maxlength="60"
                               autocomplete="name" placeholder="Masukkan nama lengkap">
                    </div>
                </div>

                <!-- No HP -->
                <div class="field">
                    <div class="field-label">
                        <label for="hp">No HP / WhatsApp</label>
                        <span class="chip-wa">
                            <img src="<?php echo $base; ?>assets/img/pesan.svg" alt="" width="12" height="12">
                            Notifikasi WA
                        </span>
                    </div>
                    <div class="input-ikon">
                        <img src="<?php echo $base; ?>assets/img/telepon.svg" alt="" width="20" height="20">
                        <input type="tel" id="hp" name="hp" required inputmode="numeric"
                               pattern="08[0-9]{8,11}" title="Awali dengan 08, total 10-13 angka. Contoh: 081234567890"
                               autocomplete="tel" placeholder="081234567890">
                    </div>
                    <p class="bantuan">Voucher e-ticket kode unik akan dikirimkan otomatis ke nomor ini.</p>
                </div>

                <!-- Tanggal -->
                <div class="field">
                    <div class="field-label"><label for="tanggal">Tanggal Booking</label></div>
                    <div class="kotak-tanggal">
                        <img src="<?php echo $base; ?>assets/img/kalender.svg" alt="" width="20" height="20">
                        <span id="teks-tanggal">Hari ini</span>
                        <img src="<?php echo $base; ?>assets/img/chevron-bawah.svg" alt="" width="18" height="18">
                        <!-- input tanggal asli: transparan, menutupi kotak -->
                        <input type="date" id="tanggal" name="tanggal" required>
                    </div>
                </div>

                <!-- Jam mulai & estimasi selesai -->
                <div class="dua-kolom">
                    <div class="field">
                        <div class="field-label"><label for="jam">Jam Mulai</label></div>
                        <select id="jam" name="jam" class="pilih-jam" required></select>
                    </div>
                    <div class="field">
                        <div class="field-label"><span class="label-field">Estimasi Selesai</span></div>
                        <div class="kotak-selesai">
                            <img src="<?php echo $base; ?>assets/img/jam.svg" alt="" width="20" height="20">
                            <span id="teks-selesai">16.00 WIB</span>
                        </div>
                    </div>
                </div>

                <!-- Durasi -->
                <fieldset class="field">
                    <legend>Pilih Durasi Sewa</legend>
                    <div class="durasi-daftar">
                        <label class="durasi"><input type="radio" name="durasi" value="1"><span>1 Jam</span></label>
                        <label class="durasi"><input type="radio" name="durasi" value="2" checked><span>2 Jam</span></label>
                        <label class="durasi"><input type="radio" name="durasi" value="3"><span>3 Jam</span></label>
                        <label class="durasi"><input type="radio" name="durasi" value="4"><span>4 Jam</span></label>
                    </div>
                </fieldset>
            </section>

            <!-- ===== Rincian pembayaran ===== -->
            <section class="kartu">
                <h2 class="judul-kartu">
                    <span class="ikon-kotak"><img src="<?php echo $base; ?>assets/img/struk.svg" alt="" width="18" height="18"></span>
                    Rincian Pembayaran
                </h2>

                <div class="rincian-baris">
                    <span id="rincian-tarif-label">Tarif Sewa (Rp 10.000 x 2 Jam)</span>
                    <span class="nilai" id="rincian-tarif">Rp 20.000</span>
                </div>
                <div class="rincian-baris">
                    <span>Biaya Platform &amp; Sanitasi Booth</span>
                    <span class="nilai hijau">Gratis</span>
                </div>
                <div class="rincian-baris">
                    <span id="rincian-stik">DualShock 4 Wireless Controller (2×)</span>
                    <span class="nilai hijau">Termasuk</span>
                </div>

                <hr class="rincian-garis">

                <div class="total">
                    <div>
                        <p class="label-total">Total Tagihan</p>
                        <p class="label-kecil">Bayar saat check-in kasir</p>
                    </div>
                    <p class="total-angka" id="total-tagihan">Rp 20.000</p>
                </div>
            </section>

            <!-- ===== Catatan ===== -->
            <div class="kotak-info">
                <img src="<?php echo $base; ?>assets/img/info.svg" alt="" width="20" height="20">
                <p>Harap hadir di lokasi <strong>10 menit</strong> sebelum jadwal main. Reservasi bilik otomatis terkunci setelah konfirmasi.</p>
            </div>

            <!-- ===== Tombol di dasar layar ===== -->
            <div class="bar-bawah">
                <div class="bar-bawah-isi">
                    <button type="submit" class="btn-konfirmasi">
                        Konfirmasi Booking
                        <img src="<?php echo $base; ?>assets/img/panah-kanan.svg" alt="" width="18" height="18">
                    </button>
                </div>
            </div>

        </form>

<?php include __DIR__ . '/includes/footer.php'; ?>