const daftar = document.querySelector("#daftar-produk");
const info = document.querySelector("#info-katalog");
const cari = document.querySelector("#cari");
const kategori = document.querySelector("#kategori");
const urutan = document.querySelector("#urutan");

if (daftar && info && cari && kategori && urutan) {
  const kartuAwal = Array.from(daftar.querySelectorAll(".kartu-menu"));
  const dataProduk = kartuAwal.map((kartu, index) => ({
    kartu,
    index,
    nama: kartu.querySelector("h3").textContent,
    kategori: kartu.querySelector("span").textContent,
    harga: Number(kartu.querySelector("p").textContent.replace(/\D/g, "")),
  }));

  function tampilkan() {
    const kata = cari.value.trim().toLocaleLowerCase("id");
    const hasil = dataProduk
      .filter((produk) => produk.nama.toLocaleLowerCase("id").includes(kata))
      .filter((produk) => kategori.value === "semua" || produk.kategori === kategori.value);

    if (urutan.value === "termurah") {
      hasil.sort((a, b) => a.harga - b.harga || a.index - b.index);
    } else if (urutan.value === "termahal") {
      hasil.sort((a, b) => b.harga - a.harga || a.index - b.index);
    }

    dataProduk.forEach((produk) => {
      produk.kartu.hidden = !hasil.includes(produk);
    });
    hasil.forEach((produk) => daftar.appendChild(produk.kartu));
    info.textContent = hasil.length
      ? `${hasil.length} menu ditampilkan`
      : "Menu tidak ditemukan.";
  }

  cari.addEventListener("input", tampilkan);
  kategori.addEventListener("change", tampilkan);
  urutan.addEventListener("change", tampilkan);
  tampilkan();
}
