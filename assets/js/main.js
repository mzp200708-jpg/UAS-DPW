/* main.js: dipakai semua halaman */
(() => {
  // function reusable untuk memasang CSS
  function tambahGaya(css) {
    const gaya = document.createElement("style");
    gaya.textContent = css;
    document.head.appendChild(gaya);
  }

  // alamat gambar dihitung dari letak main.js
  const VIDEO = new URL("cantarella.mp4", document.currentScript.src).href;

  // gaya untuk modal dan FAQ
  tambahGaya(`
    .modal-latar { position: fixed; inset: 0; z-index: 999; display: flex;
      align-items: center; justify-content: center; padding: 16px;
      background: rgba(28, 24, 74, 0.6); backdrop-filter: blur(6px); }
    .modal-latar[hidden] { display: none; }
    .modal-kotak { width: min(520px, 100%); display: flex; flex-direction: column;
      gap: 12px; animation: modal-muncul 0.22s ease-out; }
    .modal-pesan { margin: 0; padding: 14px 18px; border-radius: 18px;
      text-align: center; font-size: 18px; font-weight: 700; color: #2c2a6b;
      background: rgba(232, 236, 255, 0.92); border: 1px solid #aab4f5; }
    .modal-gambar { display: flex; align-items: flex-end; justify-content: center;
      gap: 16px; aspect-ratio: 16 / 9; padding: 16px; border-radius: 22px;
      position: relative; overflow: hidden; background: #2c2a6b; border: 2px solid #aab4f5;
      box-shadow: 0 24px 60px rgba(28, 24, 74, 0.5); }
    .modal-gambar video { position: absolute; inset: 0; width: 100%; height: 100%;
      object-fit: cover; pointer-events: none; }
    .modal-gambar button { position: relative; z-index: 1; flex: 1; max-width: 170px; padding: 12px; border-radius: 30px;
      font: inherit; font-weight: 700; color: #fff; cursor: pointer;
      text-shadow: 0 1px 4px rgba(20, 16, 60, 0.8);
      background: rgba(120, 130, 230, 0.28);
      border: 1px solid rgba(255, 255, 255, 0.65);
      backdrop-filter: blur(10px) saturate(150%);
      -webkit-backdrop-filter: blur(10px) saturate(150%);
      box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.5), 0 8px 20px rgba(28, 24, 74, 0.35);
      transition: transform 0.2s, background 0.2s; }
    .modal-gambar button:hover { transform: translateY(-2px);
      background: rgba(120, 130, 230, 0.5); }
    .modal-gambar .modal-ya { background: rgba(170, 100, 220, 0.45); }
    .modal-gambar .modal-ya:hover { background: rgba(170, 100, 220, 0.7); }
    @keyframes modal-muncul { from { opacity: 0; transform: scale(0.9); } }
    .faq { width: min(700px, 92%); margin: 32px auto; }
    .faq-item { margin-bottom: 10px; border-radius: 12px; overflow: hidden;
      background: #71364f; color: #fff0f6; }
    .faq-tanya { width: 100%; display: flex; justify-content: space-between;
      gap: 12px; padding: 16px; border: 0; background: none; color: inherit;
      font: inherit; font-weight: bold; text-align: left; cursor: pointer; }
    .faq-tanya::after { content: "+"; }
    .faq-tanya[aria-expanded="true"]::after { content: "\\2212"; }
    .faq-jawab { padding: 0 16px 16px; line-height: 1.6; }
    .faq-jawab[hidden] { display: none; }
  `);

  /* ACCORDION FAQ EKSKLUSIF */
  const tombolFaq = document.querySelectorAll(".faq-tanya");

  function aturFaq(tombol, buka) {
    tombol.setAttribute("aria-expanded", buka);
    tombol.nextElementSibling.hidden = !buka;
  }

  tombolFaq.forEach((tombol) => {
    aturFaq(tombol, false);
    tombol.addEventListener("click", () => {
      const sedangTertutup = tombol.getAttribute("aria-expanded") === "false";
      tombolFaq.forEach((lain) => aturFaq(lain, false));
      aturFaq(tombol, sedangTertutup);
    });
  });

  /* MODAL KONFIRMASI HAPUS */
  const modal = document.createElement("div");
  modal.className = "modal-latar";
  modal.hidden = true;
  modal.innerHTML = `
    <div class="modal-kotak" role="dialog" aria-modal="true">
      <p class="modal-pesan"></p>
      <div class="modal-gambar">
        <video src="${VIDEO}" muted loop playsinline preload="auto"></video>
        <button type="button" class="modal-batal">Batal</button>
        <button type="button" class="modal-ya">Ya, hapus</button>
      </div>
    </div>`;
  document.body.appendChild(modal);

  let target = null;
  let disetujui = false;
  const video = modal.querySelector("video");
  video.muted = true;
  const tutup = () => {
    modal.hidden = true;
    video.pause();
  };

  // ditangkap lebih dulu, sebelum aksi hapus yang lain jalan
  document.addEventListener(
    "click",
    (e) => {
      const tombol = e.target.closest(".btn-hapus");
      if (!tombol || disetujui) return;
      e.preventDefault();
      e.stopPropagation();
      target = tombol;
      const baris = tombol.closest("tr, .item");
      const nama =
        baris?.querySelector("h3")?.textContent ||
        baris?.cells?.[1]?.textContent.trim() ||
        "produk ini";
      modal.querySelector(".modal-pesan").textContent = `Hapus ${nama}?`;
      modal.hidden = false;
      video.currentTime = 0;
      video.play().catch(() => {});
      modal.querySelector(".modal-batal").focus();
    },
    true,
  );

  modal.querySelector(".modal-batal").addEventListener("click", tutup);
  modal.addEventListener("click", (e) => {
    if (e.target === modal) tutup();
  });
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") tutup();
  });

  modal.querySelector(".modal-ya").addEventListener("click", () => {
    tutup();
    const baris = target.closest("tr, .item");
    const konfirmasiAsli = window.confirm;
    window.confirm = () => true; // sudah dikonfirmasi lewat modal
    disetujui = true;
    target.click(); // jalankan aksi hapus bawaan
    disetujui = false;
    window.confirm = konfirmasiAsli;
    if (baris?.isConnected) baris.remove(); // jika tidak ada aksi bawaan
  });

  /* MENU MOBILE */
  tambahGaya(`
    .tombol-menu { display: none; }
    @media (max-width: 600px) {
      .tombol-menu { display: block; padding: 8px 16px; border-radius: 10px;
        border: 1px solid #f3a9c2; background: #4a2440; color: #fff;
        font-size: 20px; cursor: pointer; }
      nav.punya-menu:not(.terbuka) a { display: none !important; }
      nav.punya-menu.terbuka { flex-direction: column; align-items: stretch;
        text-align: center; }
    }
  `);

  function pasangMenu(nav) {
    const tombol = document.createElement("button");
    tombol.type = "button";
    tombol.className = "tombol-menu";
    tombol.textContent = "\u2630";
    tombol.setAttribute("aria-label", "Buka menu");
    tombol.setAttribute("aria-expanded", "false");
    tombol.addEventListener("click", () => {
      tombol.setAttribute("aria-expanded", nav.classList.toggle("terbuka"));
    });
    nav.classList.add("punya-menu");
    nav.prepend(tombol);
  }

  document.querySelectorAll("nav").forEach(pasangMenu);

  /* DARK MODE */
  tambahGaya(`
    button.tombol-gelap { display: inline-flex; flex: none; align-items: center;
      justify-content: center; width: 40px; height: 40px; margin: 0; padding: 0;
      line-height: 1; font-size: 18px; border-radius: 50%; cursor: pointer;
      border: 1px solid #cbbdf0; background: #4a3f70; color: #fff; }
    button.tombol-gelap.melayang { position: fixed; right: 16px; bottom: 16px; z-index: 900; }
    .sidebar button.tombol-gelap { align-self: flex-start; margin-top: 8px; }
    html.gelap { color-scheme: dark; }
    html.gelap body { color: #efecf8; }
       html.gelap::after { content: ""; position: fixed; inset: 0; z-index: 800;
      pointer-events: none; background: rgba(14, 10, 30, 0.45); }
    html.gelap :is(h1, h2) { color: #f4efff !important;
      text-shadow: 0 2px 6px rgba(20, 14, 40, 0.85); }
    html.gelap :is(.item, .tentang, .kartu, .contact-info, .contact-form,
      .contact-cta, .faq-item, #ringkasan-belanja, form) {
      background: rgba(54, 47, 80, 0.85) !important; border-color: #7d6fae; }
    html.gelap :is(.item, .tentang, .kartu, .contact-info, .contact-form,
      .contact-cta, .faq-item, #ringkasan-belanja, form)
      :is(h3, p, label, legend, strong, span:not(.badge), .faq-tanya, .faq-jawab) {
      color: #efecf8 !important; }
    html.gelap table { background: transparent !important; }
    html.gelap td { background: rgba(54, 47, 80, 0.9) !important;
      color: #efecf8 !important; }
    html.gelap th { background: #5d4f8c !important; color: #fff !important; }
    html.gelap :is(input, select, textarea) { background: #3d355a;
      color: #efecf8; border-color: #7d6fae; }
    html.gelap :is(.sidebar, header, nav, footer) {
      background: rgba(45, 38, 70, 0.95) !important; }
    html.gelap .sidebar nav { background: transparent !important; }
    html.gelap nav a:not(.aktif) { color: #efecf8 !important; }
  `);

  const tombolGelap = document.createElement("button");
  tombolGelap.type = "button";
  tombolGelap.className = "tombol-gelap";
  // admin: di sidebar; publik: di nav
  const tempat =
    document.querySelector(".sidebar nav") || document.querySelector("nav");
  if (tempat) {
    tempat.appendChild(tombolGelap);
  } else {
    tombolGelap.classList.add("melayang");
    document.body.appendChild(tombolGelap);
  }

  function aturGelap(aktif) {
    document.documentElement.classList.toggle("gelap", aktif);
    tombolGelap.textContent = aktif ? "\u2600\uFE0F" : "\uD83C\uDF19";
    tombolGelap.setAttribute(
      "aria-label",
      aktif ? "Mode terang" : "Mode gelap",
    );
    try {
      localStorage.setItem("modeGelap", aktif);
    } catch {}
  }

  let tersimpan = false;
  try {
    tersimpan = localStorage.getItem("modeGelap") === "true";
  } catch {}
  aturGelap(tersimpan);

  tombolGelap.addEventListener("click", () => {
    aturGelap(!document.documentElement.classList.contains("gelap"));
  });

  /* TAB */
  tambahGaya(`
    .tab-daftar { display: flex; justify-content: center; gap: 10px; margin: 20px; }
    .tab-tombol { padding: 10px 28px; border-radius: 30px; border: 2px solid #c94e7d;
      background: #fff0f6; color: #71364f; font: inherit; font-weight: bold;
      cursor: pointer; }
    .tab-tombol[aria-selected="true"] { background: #c94e7d; color: #fff; }
    .tab-isi { width: min(800px, 92%); margin: 0 auto; }
    .tab-isi[hidden] { display: none; }
  `);

  function pasangTab(wadah) {
    const tombol = wadah.querySelectorAll(".tab-tombol");
    const isi = wadah.querySelectorAll(".tab-isi");

    function pilih(nomor) {
      tombol.forEach((t, i) => t.setAttribute("aria-selected", i === nomor));
      isi.forEach((p, i) => (p.hidden = i !== nomor));
    }

    tombol.forEach((t, i) => t.addEventListener("click", () => pilih(i)));
    pilih(0);
  }

  document.querySelectorAll(".tab").forEach(pasangTab);
})();
