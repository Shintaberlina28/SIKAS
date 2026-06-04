<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pemasukan Lain - SIKAS</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    :root { --sidebar-bg: #1e293b; --main-bg: #f8fafc; --accent: #3b82f6; --success: #22c55e; }
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    body { display: flex; height: 100vh; background-color: var(--main-bg); }

    .sidebar { width: 260px; background: var(--sidebar-bg); color: white; display: flex; flex-direction: column; padding: 20px 0; }
    .menu-item { display: flex; align-items: center; padding: 12px 15px; color: #cbd5e1; text-decoration: none; border-radius: 8px; font-size: 14px; margin: 0 15px 5px; }
    .menu-item.active { background: rgba(255, 255, 255, 0.1); color: white; border-left: 4px solid var(--accent); }

    .content { flex: 1; overflow-y: auto; }
    .header { background: white; padding: 15px 30px; display: flex; justify-content: space-between; border-bottom: 1px solid #e2e8f0; align-items: center; }
    .main-padding { padding: 25px 30px; }

    .btn-back {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 20px;
      padding: 8px 14px;
      background: #e2e8f0;
      color: #1e293b;
      text-decoration: none;
      font-size: 13px;
      border-radius: 8px;
      transition: all 0.2s ease;
    }

    .btn-back:hover {
      background: #cbd5f5;
      transform: translateX(-2px);
    }

    .filter-row { display: flex; gap: 15px; margin-bottom: 20px; background: white; padding: 15px; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); flex-wrap: wrap; }
    input, select { padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 6px; outline: none; }

    .banner-green { background: var(--success); color: white; padding: 25px; border-radius: 12px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; position: relative; overflow: hidden; }
    .banner-green::after { content: '📈'; position: absolute; right: 20px; font-size: 50px; opacity: 0.2; }

    .table-card { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow: hidden; }
    table { width: 100%; border-collapse: collapse; }
    th { text-align: left; font-size: 11px; color: #64748b; padding: 15px 20px; background: #fcfcfd; border-bottom: 1px solid #f1f5f9; text-transform: uppercase; }
    td { padding: 15px 20px; font-size: 13px; border-bottom: 1px solid #f1f5f9; }

    .badge { padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 600; }
    .badge-lain { background: #fae8ff; color: #a21caf; }
    .badge-donasi { background: #f0f9ff; color: #0369a1; }
    .badge-seragam { background: #ecfccb; color: #3f6212; }

    .btn-delete { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; padding: 5px 10px; border-radius: 6px; cursor: pointer; }

    .modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.45); align-items: center; justify-content: center; z-index: 999; }
    .modal-content { width: 450px; background: white; border-radius: 12px; padding: 24px; box-shadow: 0 12px 30px rgba(0,0,0,0.15); }
    .modal-title { font-size: 18px; font-weight: 600; margin-bottom: 18px; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; font-size: 13px; color: #475569; margin-bottom: 6px; }
    .form-group input, .form-group select { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; font-size: 14px; }
    .modal-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; }
    .btn-cancel { background: #e2e8f0; color: #1e293b; border: none; padding: 10px 16px; border-radius: 8px; cursor: pointer; font-weight: 500; }
    .btn-save { background: var(--accent); color: white; border: none; padding: 10px 16px; border-radius: 8px; cursor: pointer; font-weight: 600; }

    .empty-row { text-align: center; color: #64748b; padding: 24px; }
  </style>
</head>
<body>
  <aside class="sidebar">
    <div style="padding: 0 25px 30px; font-weight: 600; font-size: 20px;">SIKAS</div>
    <a href="dashboard.php" class="menu-item">🏠 Dashboard</a>
    <p style="font-size: 11px; color: #94a3b8; margin: 20px 30px 10px;">TRANSAKSI</p>
    <a href="pemasukan_lain.php" class="menu-item active">⬆️ Pemasukan Lain</a>
    <a href="pengeluaran.php" class="menu-item">⬇️ Pengeluaran</a>
  </aside>

  <main class="content">
    <header class="header">
      <div style="font-weight: 500;">Data Pemasukan</div>
      <button id="openModalBtn" style="background: var(--accent); color: white; padding: 8px 16px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">+ TAMBAH PEMASUKAN</button>
    </header>

    <div class="main-padding">
      <a href="pembayaran_spp.php" class="btn-back">← Kembali ke Menu Transaksi</a>

      <div class="filter-row">
        <input type="text" id="searchInput" placeholder="Cari no transaksi, kategori, keterangan..." style="flex: 1;">
        <button id="btnCari" style="background: var(--accent); color: white; border: none; padding: 0 20px; border-radius: 6px; cursor: pointer;">Cari</button>
      </div>

      <div class="banner-green">
        <div>
          <p style="font-size: 14px; opacity: 0.9;">Total Pemasukan</p>
          <h1 id="totalPemasukan" style="font-size: 28px;">Rp 0</h1>
        </div>
      </div>

      <div class="table-card">
        <table>
          <thead>
            <tr>
              <th>NO. TRANSAKSI</th>
              <th>TANGGAL</th>
              <th>KATEGORI</th>
              <th>KETERANGAN</th>
              <th>AKUN</th>
              <th>JUMLAH</th>
              <th>AKSI</th>
            </tr>
          </thead>
          <tbody id="pemasukanTableBody">
            <tr><td colspan="7" class="empty-row">Memuat data...</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <div class="modal" id="pemasukanModal">
    <div class="modal-content">
      <div class="modal-title">Tambah Pemasukan Lain</div>

      <div class="form-group">
        <label>Kategori</label>
        <select id="inputKategori">
          <option value="">Pilih Kategori</option>
          <option value="Donasi">Donasi</option>
          <option value="Uang kegiatan">Uang kegiatan</option>
          <option value="Denda keterlambatan">Denda keterlambatan</option>
          <option value="Lain-lain">Lain-lain</option>
        </select>
      </div>

      <div class="form-group">
        <label>Keterangan</label>
        <input type="text" id="inputKeterangan" placeholder="Contoh: Donasi dari alumni">
      </div>

      <div class="form-group">
        <label>Akun</label>
        <input type="text" id="inputAkun" placeholder="Contoh: Pendapatan Lain" value="Pendapatan Lain">
      </div>

      <div class="form-group">
        <label>Jumlah</label>
        <input type="number" id="inputJumlah" placeholder="Contoh: 1000000">
      </div>

      <div class="modal-actions">
        <button class="btn-cancel" id="closeModalBtn">Batal</button>
        <button class="btn-save" id="saveBtn">Simpan</button>
      </div>
    </div>
  </div>

  <script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
    import {
      getFirestore,
      collection,
      addDoc,
      onSnapshot,
      deleteDoc,
      doc,
      serverTimestamp,
      query,
      orderBy
    } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-firestore.js";

    const firebaseConfig = {
  apiKey: "AIzaSyBmwsGNPs_FNGmfaiTTno0m7rJe9l-MX4s",
  authDomain: "sikas-16372.firebaseapp.com",
  projectId: "sikas-16372",
  storageBucket: "sikas-16372.firebasestorage.app",
  messagingSenderId: "131251836015",
  appId: "1:131251836015:web:0e0dd5f745458482c5e99a"
};

    const app = initializeApp(firebaseConfig);
    const db = getFirestore(app);

    const tableBody = document.getElementById("pemasukanTableBody");
    const modal = document.getElementById("pemasukanModal");
    const searchInput = document.getElementById("searchInput");

    let semuaData = [];

    function formatRupiah(angka) {
      return "Rp " + Number(angka || 0).toLocaleString("id-ID");
    }

    function getBadgeClass(kategori) {
      if (kategori === "Donasi") return "badge badge-donasi";
      if (kategori === "Seragam") return "badge badge-seragam";
      return "badge badge-lain";
    }

    function renderTable(data) {
      tableBody.innerHTML = "";

      if (data.length === 0) {
        tableBody.innerHTML = `<tr><td colspan="7" class="empty-row">Belum ada data pemasukan.</td></tr>`;
        document.getElementById("totalPemasukan").innerText = "Rp 0";
        return;
      }

      let total = 0;

      data.forEach((item) => {
        total += Number(item.jumlah || 0);

        const row = `
          <tr>
            <td><b>${item.noTrx || "-"}</b></td>
            <td>${item.tanggal || "-"}</td>
            <td><span class="${getBadgeClass(item.kategori)}">${item.kategori || "-"}</span></td>
            <td>${item.keterangan || "-"}</td>
            <td>${item.akun || "-"}</td>
            <td style="color: #059669; font-weight: 600;">${formatRupiah(item.jumlah)}</td>
            <td>
              <button class="btn-delete" data-id="${item.id}">🗑️ Hapus</button>
            </td>
          </tr>
        `;
        tableBody.insertAdjacentHTML("beforeend", row);
      });

      document.getElementById("totalPemasukan").innerText = formatRupiah(total);

      document.querySelectorAll(".btn-delete").forEach((btn) => {
        btn.onclick = () => hapusData(btn.getAttribute("data-id"));
      });
    }

    const q = query(collection(db, "pemasukan_lain"), orderBy("createdAt", "desc"));
    onSnapshot(q, (snapshot) => {
      semuaData = [];
      snapshot.forEach((docSnap) => {
        semuaData.push({
          id: docSnap.id,
          ...docSnap.data()
        });
      });
      renderTable(semuaData);
    });

    document.getElementById("saveBtn").onclick = async () => {
      const kategori = document.getElementById("inputKategori").value;
      const keterangan = document.getElementById("inputKeterangan").value.trim();
      const akun = document.getElementById("inputAkun").value.trim();
      const jumlah = Number(document.getElementById("inputJumlah").value);

      if (!kategori || !keterangan || !akun || !jumlah) {
        alert("Semua data wajib diisi.");
        return;
      }

      const tanggalDisplay = new Date().toLocaleDateString("id-ID");
      const tanggalISO = new Date().toISOString().split("T")[0];
      const noTrx = "IN-" + Date.now();

      try {
        // simpan pemasukan
        await addDoc(collection(db, "pemasukan_lain"), {
          noTrx,
          tanggal: tanggalDisplay,
          tanggalISO,
          kategori,
          keterangan,
          akun,
          jumlah,
          createdAt: serverTimestamp()
        });

        // simpan jurnal umum
        await addDoc(collection(db, "jurnal_umum"), {
          tanggal: tanggalDisplay,
          tanggalISO: tanggalISO,
          keterangan: "Pemasukan - " + keterangan,
          jenis: "Umum",
          ref: "Auto",
          akunDebit: "Kas",
          kodeDebit: "1-101",
          akunKredit: akun,
          kodeKredit: "4-103",
          debit: jumlah,
          kredit: jumlah,
          createdAt: serverTimestamp()
        });

        alert("Pemasukan berhasil disimpan.");
        modal.style.display = "none";
        resetForm();
      } catch (error) {
        console.error("Gagal menyimpan pemasukan:", error);
        alert("Gagal menyimpan pemasukan.");
      }
    };

    async function hapusData(id) {
      const yakin = confirm("Yakin ingin menghapus data pemasukan ini?");
      if (!yakin) return;

      try {
        await deleteDoc(doc(db, "pemasukan_lain", id));
        alert("Data berhasil dihapus.");
      } catch (error) {
        console.error("Gagal menghapus data:", error);
        alert("Gagal menghapus data.");
      }
    }

    function resetForm() {
      document.getElementById("inputKategori").value = "";
      document.getElementById("inputKeterangan").value = "";
      document.getElementById("inputAkun").value = "Pendapatan Lain";
      document.getElementById("inputJumlah").value = "";
    }

    document.getElementById("openModalBtn").onclick = () => {
      modal.style.display = "flex";
    };

    document.getElementById("closeModalBtn").onclick = () => {
      modal.style.display = "none";
      resetForm();
    };

    window.addEventListener("click", (e) => {
      if (e.target === modal) {
        modal.style.display = "none";
        resetForm();
      }
    });

    document.getElementById("btnCari").onclick = () => {
      const keyword = searchInput.value.toLowerCase().trim();

      const hasil = semuaData.filter((item) => {
        return (
          (item.noTrx || "").toLowerCase().includes(keyword) ||
          (item.kategori || "").toLowerCase().includes(keyword) ||
          (item.keterangan || "").toLowerCase().includes(keyword)
        );
      });

      renderTable(hasil);
    };
  </script>
  <script>
(function () {
  function loadVoices() {
    return new Promise((resolve) => {
      let voices = speechSynthesis.getVoices();

      if (voices.length > 0) {
        resolve(voices);
        return;
      }

      speechSynthesis.onvoiceschanged = () => {
        resolve(speechSynthesis.getVoices());
      };

      setTimeout(() => {
        resolve(speechSynthesis.getVoices());
      }, 1000);
    });
  }

  async function pilihSuaraSivia() {
    const voices = await loadVoices();

    const suaraIndonesia = voices.find(voice =>
      voice.lang.toLowerCase() === "id-id" ||
      voice.name.toLowerCase().includes("indonesia") ||
      voice.name.toLowerCase().includes("indonesian") ||
      voice.name.toLowerCase().includes("gadis") ||
      voice.name.toLowerCase().includes("ardi")
    );

    if (suaraIndonesia) return suaraIndonesia;

    const suaraNatural = voices.find(voice => {
      const name = voice.name.toLowerCase();
      return (
        name.includes("natural") ||
        name.includes("online") ||
        name.includes("neural") ||
        name.includes("female") ||
        name.includes("zira") ||
        name.includes("aria")
      );
    });

    return suaraNatural || voices[0] || null;
  }

  async function suaraSivia(teks) {
    if (!("speechSynthesis" in window)) return;
    if (!teks) return;

    speechSynthesis.cancel();

    const ucapkan = new SpeechSynthesisUtterance(teks);
    const voice = await pilihSuaraSivia();

    if (voice) {
      ucapkan.voice = voice;
      ucapkan.lang = voice.lang || "id-ID";
    } else {
      ucapkan.lang = "id-ID";
    }

    ucapkan.rate = 0.78;
    ucapkan.pitch = 0.95;
    ucapkan.volume = 1;

    speechSynthesis.speak(ucapkan);
  }

  function bersihkanNamaMenu(teks) {
    return teks
      .replace(/[^\p{L}\p{N}\s]/gu, "")
      .replace(/\s+/g, " ")
      .trim();
  }

  document.querySelectorAll("a.menu-item").forEach(menu => {
    menu.addEventListener("click", function () {
      const namaMenu = bersihkanNamaMenu(this.innerText);

      if (namaMenu) {
        sessionStorage.setItem("sivia_menu_voice", namaMenu);
      }
    });
  });

  window.addEventListener("load", function () {
    const teksMenu = sessionStorage.getItem("sivia_menu_voice");

    if (teksMenu) {
      sessionStorage.removeItem("sivia_menu_voice");

      setTimeout(() => {
        suaraSivia(teksMenu);
      }, 300);
    }
  });
})();
</script>
</body>
</html>