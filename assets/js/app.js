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
// =====================================================================
const JAM_BUKA  = 10;   // rental buka 10.00
const JAM_TUTUP = 24;   // rental tutup 24.00
const JAM_AWAL  = 14;   // jam yang dipilih lebih dulu (kalau masih tersedia)

function kodeJam(jam) {                       // 9 -> "09.00"
    return String(jam).padStart(2, "0") + ".00";
}

function tanggalISO(tgl) {                    // Date -> "2026-10-22"
    return tgl.getFullYear() + "-" +
        String(tgl.getMonth() + 1).padStart(2, "0") + "-" +
        String(tgl.getDate()).padStart(2, "0");
}

function initBooking() {
    const form = document.getElementById("form-booking");
    if (!form) return;

    // ---------- 1. Data bilik dari alamat ----------
    const param      = new URLSearchParams(window.location.search);
    const nama       = param.get("bilik") || "Bilik 01";
    const kodeKonsol = infoKonsol[param.get("konsol")] ? param.get("konsol") : "ps4";
    const konsol     = infoKonsol[kodeKonsol];
    const tarifUrl   = Number(param.get("tarif"));
    const tarif      = tarifUrl > 0 ? tarifUrl : 10000;

    isiTeks("ringkas-konsol", konsol.nama);
    isiTeks("ringkas-bilik", nama);
    isiTeks("ringkas-judul", nama + " - Pro Console");
    isiTeks("ringkas-tarif", formatRupiah(tarif));
    isiTeks("rincian-stik", konsol.stik + " Controller (2×)");
    gantiGambar("ringkas-gambar", konsol.gambar);

    // data yang ikut terkirim ke halaman berikutnya
    document.getElementById("in-bilik").value  = nama;
    document.getElementById("in-konsol").value = kodeKonsol;
    document.getElementById("in-tarif").value  = tarif;

    // tombol kembali (panah kiri) membawa data bilik yang sama
    const kembali = document.querySelector(".btn-kembali");
    if (kembali) kembali.href = kembali.href.split("?")[0] + window.location.search;

    // ---------- 2. Elemen yang dipakai ----------
    const tanggal    = document.getElementById("tanggal");
    const jamSelect  = document.getElementById("jam");
    const radioDurasi = form.querySelectorAll('input[name="durasi"]');

    const hariIni = tanggalISO(new Date());
    const batas   = new Date();
    batas.setDate(batas.getDate() + 30);      // booking maksimal 30 hari ke depan

    tanggal.min   = hariIni;
    tanggal.max   = tanggalISO(batas);
    tanggal.value = hariIni;

    function durasiTerpilih() {
        return Number(form.querySelector('input[name="durasi"]:checked').value);
    }

    // ---------- 3. Tampilkan tanggal dalam bahasa Indonesia ----------
    function perbaruiTeksTanggal() {
        if (!tanggal.value) tanggal.value = hariIni;   // kalau dikosongkan, kembali ke hari ini
        const tgl  = new Date(tanggal.value + "T00:00:00");
        const teks = tgl.toLocaleDateString("id-ID", { day: "numeric", month: "long", year: "numeric" });
        isiTeks("teks-tanggal", (tanggal.value === hariIni ? "Hari ini, " : "") + teks);
    }

    // ---------- 4. Isi pilihan jam mulai ----------
    // Aturan: tidak boleh sebelum jam buka, tidak boleh jam yang sudah lewat (kalau
    // tanggalnya hari ini), dan jam mulai + durasi tidak boleh melewati jam tutup.
    function isiJamMulai() {
        const durasi   = durasiTerpilih();
        const sebelumnya = parseInt(jamSelect.value, 10);   // pilihan sebelumnya (NaN kalau kosong)

        let awal = JAM_BUKA;
        if (tanggal.value === hariIni) {
            awal = Math.max(JAM_BUKA, new Date().getHours() + 1);
        }
        const akhir = JAM_TUTUP - durasi;

        jamSelect.innerHTML = "";

        if (awal > akhir) {
            // value kosong + atribut required -> form tidak bisa dikirim
            jamSelect.add(new Option("Tidak ada jam tersedia", ""));
            return;
        }

        for (let jam = awal; jam <= akhir; jam++) {
            jamSelect.add(new Option(kodeJam(jam) + " WIB", kodeJam(jam)));
        }

        // pertahankan pilihan sebelumnya kalau masih ada; kalau tidak, pakai jam terdekat
        const diinginkan = isNaN(sebelumnya) ? JAM_AWAL : sebelumnya;
        const dipilih    = Math.min(Math.max(diinginkan, awal), akhir);
        jamSelect.value  = kodeJam(dipilih);
    }

    // ---------- 5. Hitung estimasi selesai dan rincian pembayaran ----------
    function perbaruiRincian() {
        const durasi = durasiTerpilih();
        const mulai  = parseInt(jamSelect.value, 10);
        const total  = tarif * durasi;

        const selesai = isNaN(mulai) ? "-" : kodeJam(mulai + durasi) + " WIB";
        isiTeks("teks-selesai", selesai);

        isiTeks("rincian-tarif-label", "Tarif Sewa (" + formatRupiah(tarif) + " x " + durasi + " Jam)");
        isiTeks("rincian-tarif", formatRupiah(total));
        isiTeks("total-tagihan", formatRupiah(total));

        document.getElementById("in-selesai").value = isNaN(mulai) ? "" : kodeJam(mulai + durasi);
        document.getElementById("in-total").value   = total;
    }

    // ---------- 6. Pasang pendengar perubahan ----------
    tanggal.addEventListener("change", function () {
        perbaruiTeksTanggal();
        isiJamMulai();
        perbaruiRincian();
    });

    // klik di mana saja pada kotak tanggal langsung membuka kalender
    tanggal.addEventListener("click", function () {
        try { tanggal.showPicker(); } catch (e) { /* browser lama: abaikan */ }
    });

    radioDurasi.forEach(function (radio) {
        radio.addEventListener("change", function () {
            isiJamMulai();
            perbaruiRincian();
        });
    });

    jamSelect.addEventListener("change", perbaruiRincian);

    // ---------- 7. Tampilan awal ----------
    perbaruiTeksTanggal();
    isiJamMulai();
    perbaruiRincian();
}

// =====================================================================
// HALAMAN TIKET (setelah Konfirmasi Booking)
// Data dikirim oleh booking.php lewat alamat (URL).
// =====================================================================
const NOMOR_ADMIN = "6281234567890";   // GANTI: nomor WhatsApp admin, awali 62 tanpa tanda +

// Membuat kode tiket dari data booking. Data yang sama selalu menghasilkan kode yang sama,
// jadi kode tidak berubah kalau halaman di-refresh. (Ini kode contoh untuk tampilan;
// kode yang benar-benar unik harus dibuat oleh server.)
function buatKode(teks, tanggalISO) {
    let hash = 5381;
    for (const huruf of teks) {
        hash = ((hash * 33) ^ huruf.charCodeAt(0)) >>> 0;
    }
    const akhiran = hash.toString(16).toUpperCase().padStart(8, "0").slice(0, 4);
    return "BPS-" + tanggalISO.replace(/-/g, "") + "-" + akhiran;
}

function initTiket() {
    if (!document.getElementById("halaman-konfirmasi")) return;

    const param = new URLSearchParams(window.location.search);

    // ---------- ambil dan periksa data ----------
    const nama    = (param.get("nama") || "").trim().slice(0, 60);
    const bilik   = param.get("bilik");
    const kodeKonsol = infoKonsol[param.get("konsol")] ? param.get("konsol") : null;

    const tanggalISO = /^\d{4}-\d{2}-\d{2}$/.test(param.get("tanggal") || "") ? param.get("tanggal") : null;
    const jam        = /^\d{2}\.\d{2}$/.test(param.get("jam") || "") ? param.get("jam") : null;
    const selesai    = /^\d{2}\.\d{2}$/.test(param.get("selesai") || "") ? param.get("selesai") : null;
    const durasi     = Math.min(Math.max(Number(param.get("durasi")) || 0, 0), 4);
    const total      = Number(param.get("total")) || 0;

    // ---------- tampilkan di tiket (yang kosong tetap memakai isi bawaan HTML) ----------
    if (bilik) isiTeks("tiket-bilik", bilik);
    if (kodeKonsol) isiTeks("tiket-konsol", infoKonsol[kodeKonsol].tiket);
    if (nama) isiTeks("tiket-nama", nama);

    if (tanggalISO) {
        const [th, bl, tg] = tanggalISO.split("-");
        isiTeks("tiket-tanggal", tg + "-" + bl + "-" + th);        // 2026-10-14 -> 14-10-2026
    }
    if (jam && selesai) isiTeks("tiket-jam", jam + " - " + selesai + " WIB");
    if (durasi > 0)     isiTeks("tiket-durasi", durasi + " Jam");
    if (total > 0)      isiTeks("tiket-total", formatRupiah(total));

    // ---------- kode reservasi ----------
    const tanggalKode = tanggalISO || new Date().toISOString().slice(0, 10);
    const kode = buatKode(
        [bilik, tanggalISO, jam, param.get("hp"), nama].join("|"),
        tanggalKode
    );
    isiTeks("kode-reservasi", kode);

    // ---------- tombol kembali membawa data yang sama ----------
    const kembali = document.querySelector(".btn-kembali");
    if (kembali) kembali.href = kembali.href.split("?")[0] + window.location.search;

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

document.addEventListener("DOMContentLoaded", function () {
    initReservasi();
    initBooking();
    initTiket();
});