(() => {
  const base = document.currentScript.src;
  const link = document.createElement("link");
  link.rel = "stylesheet";
  link.href = new URL("cursor-v3.css", base);
  document.head.appendChild(link);

  if (!matchMedia("(pointer: fine)").matches) return;
  const chibi = new Image();
  chibi.src = new URL("sw.png", base);
  chibi.alt = "";
  chibi.onerror = () => alert("Gambar tidak ketemu di: " + chibi.src);
  chibi.style.cssText =
    "position:fixed;left:0;top:0;width:64px;pointer-events:none;z-index:99998;display:none;transition:translate .15s ease-out";
  addEventListener("DOMContentLoaded", () => document.body.appendChild(chibi));
  addEventListener("pointermove", (e) => {
    chibi.style.display = "block";
    chibi.style.translate = `${e.clientX + 28}px ${e.clientY + 28}px`;
  });
})();
(() => {
  if (matchMedia("(pointer: coarse), (prefers-reduced-motion: reduce)").matches)
    return;
  const colors = ["#ffe840", "#ff9628", "#ff5cc8", "#7affcd", "#40d6ff"];
  let last = 0;
  function bit(x, y, dx, dy, ms) {
    const el = document.createElement("i");
    el.className = "px-bit";
    el.style.cssText = `left:${x}px;top:${y}px;background:${colors[(Math.random() * 4) | 0]}`;
    document.body.appendChild(el);
    el.animate(
      [
        { transform: "none", opacity: 1 },
        { transform: `translate(${dx}px,${dy}px)`, opacity: 0 },
      ],
      { duration: ms, easing: "steps(6)" },
    ).onfinish = () => el.remove();
  }
  addEventListener("pointermove", (e) => {
    if (e.timeStamp - last < 40) return;
    last = e.timeStamp;
    bit(e.clientX + 14, e.clientY + 18, Math.random() * 16 - 8, 20, 450);
  });
  addEventListener("pointerdown", (e) => {
    for (let i = 0; i < 8; i++) {
      const a = (i * Math.PI) / 4;
      bit(e.clientX, e.clientY, Math.cos(a) * 32, Math.sin(a) * 32, 400);
    }
  });

  let frame = 0;
  setInterval(() => {
    const c = document.documentElement.classList;
    c.remove("f" + frame);
    frame = (frame + 1) % 4;
    c.add("f" + frame);
  }, 160);
})();
