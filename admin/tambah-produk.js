
(() => {
    // Mencegah inisialisasi audio ganda
    if (window.ambaAudioInitialized) return;
    window.ambaAudioInitialized = true;

    const audio = new Audio("cyberpunk amv.mp3");
    const storageKey = "ambaAdminChisaTime";

    if (localStorage.getItem(storageKey) === null) {
        localStorage.setItem(storageKey, "0");
    }

    audio.loop = true;

    // Menyimpan posisi musik
    function savePosition() {
        localStorage.setItem(storageKey, audio.currentTime);
    }

    // Mengembalikan posisi musik
    function restorePosition() {
        const savedTime = Number(localStorage.getItem(storageKey));

        if (
            Number.isFinite(savedTime) &&
            savedTime >= 0 &&
            savedTime < audio.duration
        ) {
            audio.currentTime = savedTime;
        }
    }

    function startAudio() {
        if (audio.readyState < HTMLMediaElement.HAVE_METADATA) return;

        restorePosition();

        audio.play().catch(error => {
            console.log("Audio tidak dapat diputar:", error);
        });
    }

    // Pulihkan posisi sebelum musik mulai diputar.
    audio.addEventListener("loadedmetadata", startAudio, { once: true });
    if (audio.readyState >= HTMLMediaElement.HAVE_METADATA) {
        audio.removeEventListener("loadedmetadata", startAudio);
        startAudio();
    }

    // Simpan posisi selama musik berjalan
    audio.addEventListener("timeupdate", savePosition);
    document.addEventListener("visibilitychange", () => {
        if (document.hidden) savePosition();
    });

    // Ketika meninggalkan halaman
    window.addEventListener("pagehide", () => {
        savePosition();
        audio.pause();
    });

    // Ketika kembali ke halaman sebelumnya
    window.addEventListener("pageshow", event => {
        if (event.persisted) {
            startAudio();
        }
    });
})();
