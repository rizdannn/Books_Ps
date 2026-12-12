// =====================================================================
// DATA & FUNGSI BANTU (dipakai oleh halaman Reservasi dan Booking)
// =====================================================================

const infoKonsol = {
    ps4: { nama: "PLAYSTATION 4", label: "PS4",     gambar: "controller-ps4.svg", caption: "DualShock 4 Compatible", stik: "DualShock 4 Wireless", tiket: "PS 4 Slim (2 Stick)" },
    ps5: { nama: "PLAYSTATION 5", label: "PS5 Pro", gambar: "controller-ps5.svg", caption: "DualSense Compatible",   stik: "DualSense Wireless", tiket: "PS 5 Pro (2 Stick)" }
};

function formatRupiah(angka) {
    return "Rp " + new Intl.NumberFormat("id-ID").format(angka);
}

function isiTeks(id, teks) {
    const el = document.getElementById(id);
    if (el) el.textContent = teks;      // textContent = aman, teks tidak dijalankan sebagai HTML
}

// Mengganti nama file gambar controller (controller-ps4.svg <-> controller-ps5.svg)
function gantiGambar(id, namaFile) {
    const img = document.getElementById(id);
    if (img) img.src = img.src.replace(/controller-ps\d\.svg/, namaFile);
}


// =====================================================================
// HALAMAN RESERVASI (detail bilik)
// Data bilik dibaca dari alamat, contoh:
//   reservasi.php?bilik=Bilik+03&konsol=ps5&tarif=15000
// =====================================================================
function initReservasi() {
    if (!document.getElementById("halaman-reservasi")) return;

    const param  = new URLSearchParams(window.location.search);
    const nama   = param.get("bilik");
    const konsol = infoKonsol[param.get("konsol")];
    const tarif  = Number(param.get("tarif"));

    if (nama) isiTeks("nomor-bilik", nama);

    if (konsol) {
        isiTeks("label-konsol", konsol.label);
        isiTeks("caption-konsol", konsol.caption);
        isiTeks("stik-konsol", konsol.stik);
        gantiGambar("gambar-konsol", konsol.gambar);
    }

    if (tarif > 0) {
        isiTeks("tarif-bilik", formatRupiah(tarif));
        isiTeks("tarif-total", formatRupiah(tarif));
    }

    // Tombol "Lanjut Booking": bawa data bilik yang sama ke halaman booking
    const lanjut = document.getElementById("btn-lanjut");
    if (lanjut) lanjut.href = lanjut.href.split("?")[0] + window.location.search;
}


// =====================================================================
// HALAMAN BOOKING (form data diri, jadwal, durasi, rincian pembayaran)
// Data bilik, tarif, jam yang sudah dipesan, dan tanggal hari ini datang dari
// server (atribut data-* pada <form> di booking.php), bukan dari alamat.
// =====================================================================

const JAM_BUKA  = 0;    // rental buka 24 jam (00.00)
const JAM_TUTUP = 24;   // rental tutup 24.00
const JAM_AWAL  = 14;   // jam yang dipilih lebih dulu (kalau masih tersedia)

function kodeJam(jam) {                       // 9 -> "09.00"
    return String(jam).padStart(2, "0") + ".00";
}

function initBooking() {
    const form = document.getElementById("form-booking");
    if (!form) return;

    // ---------- 1. Data dari server ----------
    const nama       = form.dataset.bilik;
    const kodeKonsol = infoKonsol[form.dataset.konsol] ? form.dataset.konsol : "ps4";
    const konsol     = infoKonsol[kodeKonsol];
    const tarif      = Number(form.dataset.tarif) || 0;
    const hariIni    = form.dataset.hariIni;                 // "2026-11-02" (tanggal server)
    const jamSekarang = Number(form.dataset.jamSekarang);    // jam server, 0-23

    let terisi = [];                                         // contoh: [[14,16],[18,20]]
    try { terisi = JSON.parse(form.dataset.terisi || "[]"); } catch (e) { terisi = []; }

    isiTeks("ringkas-konsol", konsol.nama);
    isiTeks("ringkas-bilik", nama);
    isiTeks("ringkas-judul", nama + " - Pro Console");
    isiTeks("ringkas-tarif", formatRupiah(tarif));
    isiTeks("rincian-stik", konsol.stik + " Controller (2×)");
    gantiGambar("ringkas-gambar", konsol.gambar);

    // tombol kembali (panah kiri) membawa data bilik yang sama
    const kembali = document.querySelector(".btn-kembali");
    if (kembali && form.dataset.dariAdmin !== "1") kembali.href = kembali.href.split("?")[0] + "?bilik=" + encodeURIComponent(nama) +
        "&konsol=" + kodeKonsol + "&tarif=" + tarif;

    // ---------- 2. Elemen yang dipakai ----------
    const jamSelect   = document.getElementById("jam");
    const btnKirim    = document.getElementById("btn-konfirmasi");
    const radioDurasi = form.querySelectorAll('input[name="durasi"]');

    function durasiTerpilih() {
        return Number(form.querySelector('input[name="durasi"]:checked').value);
    }

    // ---------- 3. Tanggal: hanya hari ini ----------
    const tgl = new Date(hariIni + "T00:00:00");
    isiTeks("teks-tanggal", "Hari ini, " +
        tgl.toLocaleDateString("id-ID", { day: "numeric", month: "long", year: "numeric" }));

    // ---------- 4. Isi pilihan jam mulai ----------
    // Aturan: tidak boleh sebelum jam buka, tidak boleh jam yang sudah lewat,
    // jam mulai + durasi tidak boleh melewati jam tutup, dan tidak boleh bertabrakan
    // dengan jam yang sudah dipesan orang lain di bilik ini.
    function bentrok(jam, durasi) {
        return terisi.some(function (t) { return jam < t[1] && jam + durasi > t[0]; });
    }

    function isiJamMulai() {
        const durasi     = durasiTerpilih();
        const sebelumnya = parseInt(jamSelect.value, 10);   // pilihan sebelumnya (NaN kalau kosong)
        // pelanggan: mulai jam berikutnya; kasir (dari admin): boleh jam sekarang
        const awal       = Math.max(JAM_BUKA, jamSekarang + (form.dataset.dariAdmin === "1" ? 0 : 1));
        const akhir      = JAM_TUTUP - durasi;

        const tersedia = [];
        for (let jam = awal; jam <= akhir; jam++) {
            if (!bentrok(jam, durasi)) tersedia.push(jam);
        }

        jamSelect.innerHTML = "";

        if (tersedia.length === 0) {
            // value kosong + atribut required -> form tidak bisa dikirim
            jamSelect.add(new Option("Tidak ada jam tersedia", ""));
            if (btnKirim) btnKirim.disabled = true;
            return;
        }

        tersedia.forEach(function (jam) {
            jamSelect.add(new Option(kodeJam(jam) + " WIB", kodeJam(jam)));
        });
        if (btnKirim) btnKirim.disabled = false;

        // pertahankan pilihan sebelumnya kalau masih ada; kalau tidak, pakai jam awal / terdekat
        let dipilih = tersedia[0];
        if (tersedia.indexOf(sebelumnya) !== -1) dipilih = sebelumnya;
        else if (tersedia.indexOf(JAM_AWAL) !== -1) dipilih = JAM_AWAL;
        jamSelect.value = kodeJam(dipilih);
    }

    // ---------- 5. Hitung estimasi selesai dan rincian pembayaran ----------
    // (total ini hanya tampilan; total yang disimpan dihitung ulang oleh server)
    function perbaruiRincian() {
        const durasi = durasiTerpilih();
        const mulai  = parseInt(jamSelect.value, 10);
        const total  = tarif * durasi;

        isiTeks("teks-selesai", isNaN(mulai) ? "-" : kodeJam(mulai + durasi) + " WIB");
        isiTeks("rincian-tarif-label", "Tarif Sewa (" + formatRupiah(tarif) + " x " + durasi + " Jam)");
        isiTeks("rincian-tarif", formatRupiah(total));
        isiTeks("total-tagihan", formatRupiah(total));
    }

    // ---------- 6. Pasang pendengar perubahan ----------
    radioDurasi.forEach(function (radio) {
        radio.addEventListener("change", function () {
            isiJamMulai();
            perbaruiRincian();
        });
    });

    jamSelect.addEventListener("change", perbaruiRincian);

    // ---------- 7. Tampilan awal ----------
    isiJamMulai();
    perbaruiRincian();
}

// =====================================================================
// HALAMAN TIKET (setelah Konfirmasi Booking)
// Semua isi tiket sudah ditulis server (konfirmasi.php membaca database);
// di sini hanya tombol Salin, Simpan Struk, dan Chat Admin.
// =====================================================================
const NOMOR_ADMIN = "6281234567890";   // GANTI: nomor WhatsApp admin, awali 62 tanpa tanda +

function initTiket() {
    if (!document.getElementById("halaman-konfirmasi")) return;

    const elKode = document.getElementById("kode-reservasi");
    const kode   = elKode ? elKode.textContent.trim() : "";

    // ---------- tombol Salin ----------
    const btnSalin = document.getElementById("btn-salin");
    if (btnSalin) {
        btnSalin.addEventListener("click", async function () {
            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(kode);
                } else {
                    // cara cadangan untuk alamat http biasa (contoh: situs .test)
                    const kotak = document.createElement("textarea");
                    kotak.value = kode;
                    document.body.appendChild(kotak);
                    kotak.select();
                    document.execCommand("copy");
                    kotak.remove();
                }
                isiTeks("teks-salin", "Tersalin!");
            } catch (e) {
                isiTeks("teks-salin", "Gagal");
            }
            setTimeout(function () { isiTeks("teks-salin", "Salin"); }, 2000);
        });
    }

    // ---------- tombol Simpan Struk: membuka dialog cetak (bisa disimpan sebagai PDF) ----------
    const btnCetak = document.getElementById("btn-cetak");
    if (btnCetak) btnCetak.addEventListener("click", function () { window.print(); });

    // ---------- tombol Chat Admin: membuka WhatsApp dengan pesan siap kirim ----------
    const btnChat = document.getElementById("btn-chat");
    if (btnChat) {
        const pesan = "Halo admin Neo Rental PS, saya sudah booking. Kode reservasi: " + kode;
        btnChat.href = "https://wa.me/" + NOMOR_ADMIN + "?text=" + encodeURIComponent(pesan);
    }
}

// =====================================================================
// KOLEKSI GAME TERSEDIA (filter konsol instan dengan event delegation)
// =====================================================================
function terapkanFilterGame(section, pilih) {
    const filterBtns     = section.querySelectorAll(".game-filter button[data-filter]");
    const spotlightItems = section.querySelectorAll(".game-spotlight");
    const spotlightWrap  = section.querySelector("#game-spotlight-wrap");
    const cards          = section.querySelectorAll(".game-card");
    const gridWrap       = section.querySelector("#game-grid");
    const kosong         = section.querySelector("#game-kosong");
    const emptyJudul     = section.querySelector("#game-empty-judul");
    const emptyTeks      = section.querySelector("#game-empty-teks");

    let tampilSpotlight = 0;
    let tampilGrid = 0;

    filterBtns.forEach(function (b) {
        const aktif = b.dataset.filter === pilih;
        b.classList.toggle("aktif", aktif);
        b.setAttribute("aria-selected", aktif ? "true" : "false");
    });

    spotlightItems.forEach(function (item) {
        const cocok = pilih === "semua" || item.dataset.konsol === pilih;
        item.hidden = !cocok;
        if (cocok) tampilSpotlight++;
    });

    cards.forEach(function (card) {
        const cocok = pilih === "semua" || card.dataset.konsol === pilih;
        card.hidden = !cocok;
        if (cocok) tampilGrid++;
    });

    if (spotlightWrap) spotlightWrap.hidden = tampilSpotlight === 0;
    if (gridWrap) gridWrap.hidden = tampilGrid === 0;

    if (kosong) {
        const totalTampil = tampilSpotlight + tampilGrid;
        kosong.hidden = totalTampil > 0;
        if (totalTampil === 0 && pilih === "ps4") {
            if (emptyJudul) emptyJudul.textContent = "Daftar Game PS 4 Segera Hadir";
            if (emptyTeks) emptyTeks.textContent = "Daftar game PS 4 belum tersedia / segera hadir. Silakan cek koleksi game PS 5 kami untuk pilihan mabar seru.";
        } else if (totalTampil === 0) {
            if (emptyJudul) emptyJudul.textContent = "Belum Ada Game Tersedia";
            if (emptyTeks) emptyTeks.textContent = "Belum ada game yang terdaftar untuk kategori ini.";
        }
    }
}

// Event delegation agar tombol filter selalu merespons klik meskipun DOM berubah
document.addEventListener("click", function (e) {
    const btn = e.target.closest(".game-filter button[data-filter]");
    if (!btn) return;

    const section = btn.closest("#katalog-game");
    if (!section) return;

    terapkanFilterGame(section, btn.dataset.filter);
});

document.addEventListener("DOMContentLoaded", function () {
    initReservasi();
    initBooking();
    initTiket();
});