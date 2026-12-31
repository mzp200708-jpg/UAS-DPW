const daftar = document.querySelector("#daftar-produk");
const info = document.querySelector("#info-katalog");
const cari = document.querySelector("#cari");
const kategori = document.querySelector("#kategori");
const urutan = document.querySelector("#urutan");

const dataProduk = Array.from(daftar.querySelectorAll(".kartu-menu"), (kartu) => ({
  nama: kartu.querySelector("h3").textContent,
  kategori: kartu.querySelector("span").textContent,
  harga: Number(kartu.querySelector("p").textContent.replace(/\D/g, "")),
  gambar: kartu.querySelector("img").getAttribute("src"),
}));

const rupiah = (angka) => "Rp " + angka.toLocaleString("id-ID");

function buatKartu(produk) {
  return `
    <article class="kartu-menu">
      <img src="${produk.gambar}" alt="${produk.nama}" loading="lazy">
      <span>${produk.kategori}</span>
      <h3>${produk.nama}</h3>
      <p>${rupiah(produk.harga)}</p>
    </article>`;
}

// search, filter, dan sort diterapkan sekaligus
function tampilkan() {
  const kata = cari.value.trim().toLowerCase();

  const hasil = dataProduk
    .filter((p) => p.nama.toLowerCase().includes(kata))
    .filter((p) => kategori.value === "semua" || p.kategori === kategori.value);

  if (urutan.value === "termurah") hasil.sort((a, b) => a.harga - b.harga);
  if (urutan.value === "termahal") hasil.sort((a, b) => b.harga - a.harga);

  daftar.innerHTML = hasil.map(buatKartu).join("");
  info.textContent = hasil.length
    ? `${hasil.length} menu ditampilkan`
    : "Menu tidak ditemukan.";
}

cari.addEventListener("input", tampilkan);
kategori.addEventListener("change", tampilkan);
urutan.addEventListener("change", tampilkan);

tampilkan();
