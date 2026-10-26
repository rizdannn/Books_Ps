<?php
$page_title    = "Daftar Bilik";
$page_subtitle = "Daftar Bilik";
include __DIR__ . '/includes/header.php';
?>

        <!-- ===== Kartu sambutan ===== -->
        <section class="hero">
            <p class="hero-label">
                <img class="ikon" src="<?php echo $base; ?>assets/img/centang.svg" alt="" width="18" height="18">
                Official Gaming Hub
            </p>
            <h1>Selamat Datang di Neo Rental PS</h1>
            <p class="hero-teks">Tempat rental PlayStation ternyaman &amp; terlengkap di Kota. AC dingin, sofa empuk, snack bar, &amp; TV 4K HDR.</p>

            <div class="alamat">
                <span class="alamat-ikon">
                    <img class="ikon" src="<?php echo $base; ?>assets/img/lokasi.svg" alt="" width="16" height="16">
                </span>
                <div>
                    <p class="alamat-jalan">Jl. Puncak Borobudur No. Kav.19</p>
                    <p class="alamat-jam">Buka Setiap Hari: 10:00 - 24:00 WIB</p>
                </div>
            </div>
        </section>

        <!-- ===== Kategori konsol ===== -->
        <section class="kategori" aria-labelledby="judul-kategori">
            <div class="kategori-atas">
                <h2 id="judul-kategori">Kategori Konsol</h2>
                <p class="siap"><span class="titik-siap" aria-hidden="true"></span>6 Bilik Siap Pakai</p>
            </div>

            <nav class="filter-konsol" aria-label="Filter konsol">
                <a href="<?php echo $base; ?>index.php" class="aktif" aria-current="page">Semua PS</a>
                <a href="<?php echo $base; ?>ps4.php">PS 4</a>
                <a href="<?php echo $base; ?>ps5.php">PS 5</a>
            </nav>
        </section>

        <!-- ===== Daftar bilik ===== -->
        <section class="daftar-bilik" aria-label="Daftar bilik">

            <article class="bilik">
                <div class="bilik-atas">
                    <span class="label-konsol">PS 4</span>
                    <span class="status"><span class="titik" aria-hidden="true"></span>Tersedia</span>
                </div>
                <h3>Bilik 01</h3>
                <div class="bilik-gambar">
                    <img class="ikon" src="<?php echo $base; ?>assets/img/controller-ps4.svg" alt="" width="29" height="29">
                </div>
                <p class="tarif-label">Tarif Sewa</p>
                <p class="tarif">Rp 10.000 <span class="per-jam">/ jam</span></p>
                <a class="btn-pilih" href="<?php echo $base; ?>reservasi.php?bilik=Bilik+01&amp;konsol=ps4&amp;tarif=10000">Pilih Bilik</a>
            </article>

            <article class="bilik">
                <div class="bilik-atas">
                    <span class="label-konsol">PS 4</span>
                    <span class="status"><span class="titik" aria-hidden="true"></span>Tersedia</span>
                </div>
                <h3>Bilik 02</h3>
                <div class="bilik-gambar">
                    <img class="ikon" src="<?php echo $base; ?>assets/img/controller-ps4.svg" alt="" width="29" height="29">
                </div>
                <p class="tarif-label">Tarif Sewa</p>
                <p class="tarif">Rp 10.000 <span class="per-jam">/ jam</span></p>
                <a class="btn-pilih" href="<?php echo $base; ?>reservasi.php?bilik=Bilik+02&amp;konsol=ps4&amp;tarif=10000">Pilih Bilik</a>
            </article>

            <article class="bilik">
                <div class="bilik-atas">
                    <span class="label-konsol">PS 5 Pro</span>
                    <span class="status"><span class="titik" aria-hidden="true"></span>Tersedia</span>
                </div>
                <h3>Bilik 03</h3>
                <div class="bilik-gambar">
                    <img class="ikon" src="<?php echo $base; ?>assets/img/controller-ps5.svg" alt="" width="29" height="29">
                </div>
                <p class="tarif-label">Tarif Sewa</p>
                <p class="tarif">Rp 15.000 <span class="per-jam">/ jam</span></p>
                <a class="btn-pilih" href="<?php echo $base; ?>reservasi.php?bilik=Bilik+03&amp;konsol=ps5&amp;tarif=15000">Pilih Bilik</a>
            </article>

            <article class="bilik">
                <div class="bilik-atas">
                    <span class="label-konsol">PS 5 Pro</span>
                    <span class="status"><span class="titik" aria-hidden="true"></span>Tersedia</span>
                </div>
                <h3>Bilik 04</h3>
                <div class="bilik-gambar">
                    <img class="ikon" src="<?php echo $base; ?>assets/img/controller-ps5.svg" alt="" width="29" height="29">
                </div>
                <p class="tarif-label">Tarif Sewa</p>
                <p class="tarif">Rp 15.000 <span class="per-jam">/ jam</span></p>
                <a class="btn-pilih" href="<?php echo $base; ?>reservasi.php?bilik=Bilik+04&amp;konsol=ps5&amp;tarif=15000">Pilih Bilik</a>
            </article>

            <article class="bilik">
                <div class="bilik-atas">
                    <span class="label-konsol">PS 4</span>
                    <span class="status"><span class="titik" aria-hidden="true"></span>Tersedia</span>
                </div>
                <h3>Bilik 05</h3>
                <div class="bilik-gambar">
                    <img class="ikon" src="<?php echo $base; ?>assets/img/controller-ps4.svg" alt="" width="29" height="29">
                </div>
                <p class="tarif-label">Tarif Sewa</p>
                <p class="tarif">Rp 10.000 <span class="per-jam">/ jam</span></p>
                <a class="btn-pilih" href="<?php echo $base; ?>reservasi.php?bilik=Bilik+05&amp;konsol=ps4&amp;tarif=10000">Pilih Bilik</a>
            </article>

            <article class="bilik">
                <div class="bilik-atas">
                    <span class="label-konsol">PS 5 Pro</span>
                    <span class="status"><span class="titik" aria-hidden="true"></span>Tersedia</span>
                </div>
                <h3>Bilik 06</h3>
                <div class="bilik-gambar">
                    <img class="ikon" src="<?php echo $base; ?>assets/img/controller-ps5.svg" alt="" width="29" height="29">
                </div>
                <p class="tarif-label">Tarif Sewa</p>
                <p class="tarif">Rp 15.000 <span class="per-jam">/ jam</span></p>
                <a class="btn-pilih" href="<?php echo $base; ?>reservasi.php?bilik=Bilik+06&amp;konsol=ps5&amp;tarif=15000">Pilih Bilik</a>
            </article>

        </section>

<?php include __DIR__ . '/includes/footer.php'; ?>