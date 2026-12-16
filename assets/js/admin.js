// Filter kategori konsol (Semua PS / PS 4 / PS 5) pada halaman admin
document.addEventListener("DOMContentLoaded", function () {
    const tombol = document.querySelectorAll(".adm-filter button");
    const kartu  = document.querySelectorAll(".adm-daftar [data-konsol], .adm-grid [data-konsol], .adm-sesi-daftar [data-konsol]");
    const kosong = document.getElementById("adm-kosong");
    if (!tombol.length) return;

    tombol.forEach(function (btn) {
        btn.addEventListener("click", function () {
            const pilih = btn.dataset.filter;
            let tampil = 0;

            tombol.forEach(function (b) { b.classList.toggle("aktif", b === btn); });

            kartu.forEach(function (k) {
                const cocok = pilih === "semua" || k.dataset.konsol === pilih;
                k.hidden = !cocok;
                if (cocok) tampil++;
            });

            if (kosong) kosong.hidden = tampil > 0;
        });
    });
});

// Tombol cetak pada halaman struk admin
document.addEventListener("DOMContentLoaded", function () {
    const btnCetak = document.getElementById("adm-btn-cetak");
    if (btnCetak) btnCetak.addEventListener("click", function () { window.print(); });
});

// Modal Pengaturan Bilik (admin/index.php)
document.addEventListener("DOMContentLoaded", function () {
    const modal      = document.getElementById("adm-modal-pengaturan");
    if (!modal) return;

    const btnTutup   = document.getElementById("adm-modal-tutup");
    const btnBatal   = document.getElementById("adm-modal-batal");
    const inputId    = document.getElementById("modal-bilik-id");
    const labelBilik = document.getElementById("modal-bilik-label");
    const inputTarif = document.getElementById("modal-tarif");
    const inputDesk  = document.getElementById("modal-deskripsi");

    function tutupModal() {
        modal.hidden = true;
        document.body.style.overflow = "";
    }

    document.addEventListener("click", function (e) {
        const btnGigi = e.target.closest(".adm-gigi");
        if (!btnGigi) return;

        if (inputId) inputId.value = btnGigi.dataset.bilikId || "";
        if (labelBilik) {
            const nama   = btnGigi.dataset.bilikNama || "Bilik";
            const konsol = btnGigi.dataset.bilikKonsol || "";
            labelBilik.textContent = konsol ? nama + " \u2022 " + konsol : nama;
        }
        if (inputTarif) inputTarif.value = btnGigi.dataset.bilikTarif || "";
        if (inputDesk)  inputDesk.value  = btnGigi.dataset.bilikDeskripsi || "";

        modal.hidden = false;
        document.body.style.overflow = "hidden";
        if (inputTarif) inputTarif.focus();
    });

    if (btnTutup) btnTutup.addEventListener("click", tutupModal);
    if (btnBatal) btnBatal.addEventListener("click", tutupModal);

    modal.addEventListener("click", function (e) {
        if (e.target === modal) tutupModal();
    });

    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && !modal.hidden) {
            tutupModal();
        }
    });
});