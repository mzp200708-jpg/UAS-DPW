gantiVideo();
document.addEventListener("visibilitychange", () => {
  if (!document.hidden) gantiVideo();
});


(() => {
  if (window.ambaAudioInitialized) return;
  window.ambaAudioInitialized = true;

  const audio = new Audio("/femme.mp3"); // sesuaikan path-nya
  const storageKey = "ambafemmeTime";
  audio.loop = true;
  audio.preload = "auto";

  let ready = false; // posisi baru boleh disimpan setelah restore selesai

  function savePosition() {
    if (!ready) return;
    localStorage.setItem(storageKey, String(audio.currentTime));
  }

  function startAudio() {
    const saved = Number(localStorage.getItem(storageKey));

    const start = () => {
      if (Number.isFinite(saved) && saved > 0 && saved < audio.duration) {
        audio.currentTime = saved;
      }
      ready = true;
      audio.play().catch(err => console.log("Audio tidak dapat diputar:", err));
    };

    if (audio.readyState >= HTMLMediaElement.HAVE_METADATA) {
      start();
    } else {
      audio.addEventListener("loadedmetadata", start, { once: true });
    }
  }

  audio.addEventListener("timeupdate", savePosition);

  document.addEventListener("visibilitychange", () => {
    if (document.hidden) savePosition();
  });

  window.addEventListener("pagehide", () => {
    savePosition();
    audio.pause();
  });

  window.addEventListener("pageshow", event => {
    if (event.persisted) startAudio();
  });

  startAudio();
})();