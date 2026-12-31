const KUNCI = "produkAmba";

const dataAwal = [
  ["Latte", "Minuman", 25000], ["Americano", "Minuman", 17000],
  ["Luwak Coffee", "Minuman", 23000], ["Espresso", "Minuman", 17000],
  ["Arabica Coffee", "Minuman", 15000], ["Beef Yoshinoya Rice", "Makanan", 32000],
  ["Chicken Katsu with Curry", "Makanan", 25000], ["Fried Rice", "Makanan", 18000],
  ["Mac n' Cheese", "Makanan", 28000], ["French Fries", "Makanan", 14000]
].map(([nama, kategori, harga], i) => ({
  id: i + 1, nama, kategori, harga, status: "Tersedia"
}));

function ambil() {
  try {
    const data = JSON.parse(localStorage.getItem(KUNCI));
    return Array.isArray(data) ? data : dataAwal;
  } catch {
    return dataAwal;
  }
}

function simpan(daftar) {
  localStorage.setItem(KUNCI, JSON.stringify(daftar));
}

function aman(teks) {
  const div = document.createElement("div");
  div.textContent = String(teks ?? "");
  return div.innerHTML;
}

const tbody = document.querySelector(".tabel-produk tbody");
if (tbody) {
  const tampilkan = () => {
    tbody.innerHTML = ambil().map((p, i) => {
      const status = String(p.status ?? "Tersedia");
      const id = Number(p.id);
      return `
        <tr>
          <td>${i + 1}</td>
          <td>${aman(p.nama)}</td>
          <td>${aman(p.kategori)}</td>
          <td>Rp ${Number(p.harga).toLocaleString("id-ID")}</td>
          <td><span class="badge ${aman(status.toLowerCase())}">${aman(status)}</span></td>
          <td>
            <div class="aksi">
              <a class="btn-lihat" href="../detail-produk.php">Lihat</a>
              <a class="btn-edit" href="edit-produk.php?id=${id}">Edit</a>
              <button type="button" class="btn-hapus" data-id="${id}">Hapus</button>
            </div>
          </td>
        </tr>`;
    }).join("");
  };

  tbody.addEventListener("click", (event) => {
    const tombol = event.target.closest(".btn-hapus");
    if (!tombol || !window.confirm("Hapus produk ini?")) return;
    simpan(ambil().filter((produk) => produk.id !== Number(tombol.dataset.id)));
    tampilkan();
  });

  tampilkan();
}
