
(() => {
    // Mencegah inisialisasi audio ganda
    if (window.ambaAudioInitialized) return;
    window.ambaAudioInitialized = true;

    const audio = new Audio("./Chisa.mp3");
    const storageKey = "ambaChisaTime";

    audio.loop = true;

    // Menyimpan posisi musik
    function savePosition() {
        sessionStorage.setItem(storageKey, audio.currentTime);
    }

    // Mengembalikan posisi musik
    function restorePosition() {
        const savedTime = Number(sessionStorage.getItem(storageKey));

        if (
            Number.isFinite(savedTime) &&
            savedTime >= 0 &&
            savedTime < audio.duration
        ) {
            audio.currentTime = savedTime;
        }
    }

    // Ketika audio siap diputar
    audio.addEventListener("loadedmetadata", () => {
        restorePosition();

        audio.play().catch(error => {
            console.log("Audio tidak dapat diputar:", error);
        });
    }, { once: true });

    // Simpan posisi selama musik berjalan
    audio.addEventListener("timeupdate", savePosition);

    // Ketika meninggalkan halaman
    window.addEventListener("pagehide", () => {
        savePosition();
        audio.pause();
    });

    // Ketika kembali ke halaman sebelumnya
    window.addEventListener("pageshow", event => {
        if (event.persisted) {
            restorePosition();

            audio.play().catch(error => {
                console.log("Audio perlu interaksi pengguna:", error);
            });
        }
    });
})();
