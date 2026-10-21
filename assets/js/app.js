// ===== Tombol "Pilih Bilik" (tampilan saja, belum terhubung ke server) =====
// Satu bilik dipilih dalam satu waktu. Klik lagi untuk membatalkan.
function initPilihBilik() {
    const tombol = document.querySelectorAll(".btn-pilih");

    tombol.forEach(function (btn) {
        btn.addEventListener("click", function () {
            const kartu = btn.closest(".bilik");
            const sudahTerpilih = kartu.classList.contains("terpilih");

            // reset semua kartu
            document.querySelectorAll(".bilik").forEach(function (k) {
                k.classList.remove("terpilih");
                const b = k.querySelector(".btn-pilih");
                b.textContent = "Pilih Bilik";
                b.setAttribute("aria-pressed", "false");
            });

            // pilih kartu ini (kecuali tadi sudah terpilih -> dibatalkan)
            if (!sudahTerpilih) {
                kartu.classList.add("terpilih");
                btn.textContent = "Bilik dipilih";
                btn.setAttribute("aria-pressed", "true");
            }
        });
    });
}

document.addEventListener("DOMContentLoaded", initPilihBilik);