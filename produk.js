
(() => {
  const storageKey = "ambaEllenTime";

  // Mencegah audio ganda pada dokumen yang sama
  if (window.ambaAudioInitialized) return;
  window.ambaAudioInitialized = true;

  // Mengambil lokasi musik berdasarkan lokasi produk.js
  const scriptURL = document.currentScript.src;
  const audioURL = new URL("./Ellen Joe.mp3", scriptURL);

  const audio = new Audio(audioURL.href);
  audio.loop = true;
  audio.preload = "auto";

  let restored = false;

  // Menyimpan posisi musik
  function savePosition() {
    if (restored && Number.isFinite(audio.currentTime)) {
      sessionStorage.setItem(
        storageKey,
        String(audio.currentTime)
      );
    }
  }

  // Memulihkan posisi musik
  function restorePosition() {
    const savedTime = Number(
      sessionStorage.getItem(storageKey)
    );

    if (
      Number.isFinite(savedTime) &&
      savedTime >= 0 &&
      Number.isFinite(audio.duration) &&
      audio.duration > 0
    ) {
      audio.currentTime = savedTime % audio.duration;
    }

    restored = true;
  }

  // Ketika musik siap
  audio.addEventListener("loadedmetadata", () => {
    restorePosition();

    audio.play().catch(error => {
      console.log("Musik menunggu interaksi:", error);
    });
  }, { once: true });

  // Simpan posisi selama musik berjalan
  audio.addEventListener("timeupdate", savePosition);

  // Simpan secara berkala
  const saveInterval = setInterval(savePosition, 500);

  // Simpan sebelum berpindah halaman
  document.addEventListener("click", event => {
    const link = event.target.closest("a[href]");

    if (link) {
      savePosition();
    }
  }, true);

  // Simpan ketika halaman ditinggalkan
  window.addEventListener("pagehide", () => {
    savePosition();
    clearInterval(saveInterval);
    audio.pause();
  });

  // Simpan ketika tab tidak aktif
  document.addEventListener("visibilitychange", () => {
    if (document.hidden) savePosition();
  });
})();


document.addEventListener("DOMContentLoaded", function () {
  const menu = document.querySelector(".menu");

  const daftarSubtotal = document.getElementById("daftar-subtotal");
  const totalBelanjaElement = document.getElementById("total-belanja");
  const inputPembayaran = document.getElementById("uang-pembayaran");
  const tombolBayar = document.getElementById("btn-bayar");
  const statusPembayaran = document.getElementById("status-pembayaran");
  const hasilKembalian = document.getElementById("hasil-kembalian");
  const jumlahKembalian = document.getElementById("jumlah-kembalian");

  // Riwayat pesanan selama halaman dibuka
  let riwayatPesanan = [];
  let totalBelanja = 0;

  function formatRupiah(angka) {
    return "Rp " + angka.toLocaleString("id-ID");
  }

  function ambilHarga(item) {
    const teks = item.querySelector(".harga").textContent;
    return Number(teks.replace(/\D/g, ""));
  }

  // Menampilkan riwayat dan menghitung total
  function perbaruiRiwayat() {
    daftarSubtotal.innerHTML = "";
    totalBelanja = 0;

    riwayatPesanan.forEach(function (produk) {
      const subtotal = produk.harga * produk.jumlah;
      totalBelanja += subtotal;

      const baris = document.createElement("div");
      baris.className = "subtotal-item";

      const nama = document.createElement("span");
      nama.textContent = `${produk.nama} × ${produk.jumlah}`;

      const harga = document.createElement("strong");
      harga.textContent = formatRupiah(subtotal);

      baris.append(nama, harga);
      daftarSubtotal.appendChild(baris);
    });

    if (riwayatPesanan.length === 0) {
      daftarSubtotal.textContent = "Belum ada produk yang dipesan.";
    }

    totalBelanjaElement.textContent = formatRupiah(totalBelanja);

    hasilKembalian.hidden = true;
    statusPembayaran.textContent = "";
  }

  // Tombol tambah, kurang, dan pesan
  menu.addEventListener("click", function (e) {
    const item = e.target.closest(".item");
    if (!item) return;

    const tombolJumlah = e.target.closest(".quantity button");

    if (tombolJumlah) {
      const angka = item.querySelector(".quantity span");
      let jumlah = Number(angka.textContent);

      if (tombolJumlah.textContent.trim() === "+") {
        jumlah++;
      } else {
        jumlah = Math.max(0, jumlah - 1);
      }

      angka.textContent = jumlah;
      return;
    }

    const tombolPesan = e.target.closest(".btn-pesan");

    if (tombolPesan) {
      const nama = item.querySelector("h3").textContent;
      const harga = ambilHarga(item);
      const jumlah = Number(item.querySelector(".quantity span").textContent);

      if (jumlah <= 0) {
        statusPembayaran.textContent = "Pilih jumlah produk terlebih dahulu.";
        return;
      }

      riwayatPesanan.push({
        nama: nama,
        harga: harga,
        jumlah: jumlah,
      });

      perbaruiRiwayat();

      // Reset jumlah setelah berhasil dipesan
      item.querySelector(".quantity span").textContent = "0";

      statusPembayaran.style.color = "green";
      statusPembayaran.textContent =
        nama + " berhasil dicatat dalam riwayat pesanan.";
    }
  });

  // Proses pembayaran
  tombolBayar.addEventListener("click", function () {
    const uang = Number(inputPembayaran.value);

    hasilKembalian.hidden = true;
    statusPembayaran.style.color = "red";

    if (
      inputPembayaran.value.trim() === "" ||
      !Number.isFinite(uang) ||
      uang < 0 ||
      totalBelanja <= 0 ||
      uang < totalBelanja
    ) {
      statusPembayaran.textContent =
        "Pembayaran tidak valid atau uang pembayaran kurang.";
      return;
    }

    const kembalian = uang - totalBelanja;

    statusPembayaran.style.color = "green";
    statusPembayaran.textContent = "Pembayaran berhasil.";

    jumlahKembalian.textContent = formatRupiah(kembalian);
    hasilKembalian.hidden = false;
  });

  perbaruiRiwayat();
});
