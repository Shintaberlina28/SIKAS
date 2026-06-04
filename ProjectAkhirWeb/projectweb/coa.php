<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chart of Accounts - SIKAS</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --sidebar-bg: #1e293b;
      --main-bg: #f1f5f9;
      --accent: #3b82f6;
      --text-gray: #64748b;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    body { display: flex; height: 100vh; background-color: var(--main-bg); color: #1e293b; }

    .sidebar { width: 260px; background: var(--sidebar-bg); color: white; display: flex; flex-direction: column; padding: 20px 0; }
    .logo-area { padding: 0 25px 30px; display: flex; align-items: center; gap: 12px; font-weight: 600; font-size: 20px; }
    .logo-icon { background: var(--accent); width: 35px; height: 35px; border-radius: 8px; display: flex; align-items: center; justify-content: center; }
    .menu-section { padding: 0 15px; margin-bottom: 25px; }
    .menu-label { font-size: 11px; text-transform: uppercase; color: #94a3b8; margin-bottom: 10px; padding-left: 10px; }
    .menu-item { display: flex; align-items: center; padding: 12px 15px; color: #cbd5e1; text-decoration: none; border-radius: 8px; font-size: 14px; margin-bottom: 5px; transition: 0.3s; }
    .menu-item:hover, .menu-item.active { background: rgba(255, 255, 255, 0.1); color: white; }
    .menu-item.active { border-left: 4px solid var(--accent); }

    .content { flex: 1; overflow-y: auto; display: flex; flex-direction: column; }
    .header { background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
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
    .btn-back:hover { background: #cbd5f5; transform: translateX(-2px); }

    .coa-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 15px; margin-bottom: 25px; }
    .coa-card { background: white; padding: 15px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
    .coa-card.aset { border-left: 5px solid #3b82f6; }
    .coa-card.kewajiban { border-left: 5px solid #f87171; }
    .coa-card.modal { border-left: 5px solid #10b981; }
    .coa-card.pendapatan { border-left: 5px solid #a855f7; }
    .coa-card.beban { border-left: 5px solid #facc15; }

    .filter-box { background: white; padding: 20px; border-radius: 12px; margin-bottom: 20px; display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap; }
    .input-group { flex: 1; min-width: 180px; }
    .input-group label { display: block; font-size: 12px; color: var(--text-gray); margin-bottom: 5px; }
    input, select { width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; outline: none; font-size: 13px; }

    .btn-blue { background: var(--accent); color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 500; font-size: 13px; }

    .table-card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.02); }
    table { width: 100%; border-collapse: collapse; }
    th { text-align: left; font-size: 12px; color: var(--text-gray); padding: 12px; border-bottom: 2px solid #f1f5f9; text-transform: uppercase; }
    td { padding: 15px 12px; font-size: 13px; border-bottom: 1px solid #f1f5f9; }

    .badge { padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 500; }
    .badge-aset { background: #dbeafe; color: #1e40af; }
    .badge-kewajiban { background: #fee2e2; color: #991b1b; }
    .badge-modal { background: #d1fae5; color: #065f46; }
    .badge-pendapatan { background: #f3e8ff; color: #6b21a8; }
    .badge-beban { background: #fef9c3; color: #854d0e; }
    .badge-active { background: #dcfce7; color: #166534; }

    .action-btn { cursor: pointer; margin: 0 5px; font-size: 16px; border: none; background: none; opacity: 0.7; transition: 0.2s; }
    .action-btn:hover { opacity: 1; }

    .modal-wrap {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.45);
      align-items: center;
      justify-content: center;
      z-index: 1000;
    }
    .modal-box {
      width: 430px;
      background: white;
      border-radius: 14px;
      padding: 24px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    .modal-title {
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 18px;
    }
    .modal-footer {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-top: 20px;
    }
    .btn-light {
      background: #e2e8f0;
      color: #1e293b;
      border: none;
      padding: 10px 16px;
      border-radius: 8px;
      cursor: pointer;
    }

    .empty-row {
      text-align: center;
      color: #64748b;
      padding: 24px;
    }
  </style>
</head>
<body>

  <aside class="sidebar">
    <div class="logo-area"><div class="logo-icon">S</div> <span>SIKAS</span></div>

    <div class="menu-section">
      <a href="dashboard.php" class="menu-item">🏠 Dashboard</a>
    </div>

    <div class="menu-section">
      <p class="menu-label">Master Data</p>
      <a href="coa.php" class="menu-item active">📋 Chart of Account</a>
      <a href="siswa.php" class="menu-item">👥 Data Siswa</a>
      <a href="jenis_pembayaran.php" class="menu-item">📑 Jenis Pembayaran</a>
    </div>
  </aside>

  <main class="content">
    <header class="header">
      <div style="font-weight: 500;">Daftar Akun (Chart of Accounts)</div>
      <button class="btn-blue" id="openModalBtn">+ TAMBAH AKUN</button>
    </header>

    <div class="main-padding">
      <a href="dashboard.php" class="btn-back">← Kembali ke menu utama</a>

      <div class="coa-grid">
        <div class="coa-card aset">
          <div><p style="font-size: 12px; color: gray;">Aset</p><h2 id="countAset">0</h2></div>
          <span style="font-size: 20px;">🏢</span>
        </div>
        <div class="coa-card kewajiban">
          <div><p style="font-size: 12px; color: gray;">Kewajiban</p><h2 id="countKewajiban">0</h2></div>
          <span style="font-size: 20px;">📋</span>
        </div>
        <div class="coa-card modal">
          <div><p style="font-size: 12px; color: gray;">Modal</p><h2 id="countModal">0</h2></div>
          <span style="font-size: 20px;">💰</span>
        </div>
        <div class="coa-card pendapatan">
          <div><p style="font-size: 12px; color: gray;">Pendapatan</p><h2 id="countPendapatan">0</h2></div>
          <span style="font-size: 20px;">📈</span>
        </div>
        <div class="coa-card beban">
          <div><p style="font-size: 12px; color: gray;">Beban</p><h2 id="countBeban">0</h2></div>
          <span style="font-size: 20px;">📉</span>
        </div>
      </div>

      <div class="filter-box">
        <div class="input-group">
          <label>Cari Akun</label>
          <input type="text" id="searchAkun" placeholder="Cari kode atau nama akun...">
        </div>
        <div class="input-group">
          <label>Tipe Akun</label>
          <select id="filterTipe">
            <option value="">Semua Tipe</option>
            <option value="Aset">Aset</option>
            <option value="Kewajiban">Kewajiban</option>
            <option value="Modal">Modal</option>
            <option value="Pendapatan">Pendapatan</option>
            <option value="Beban">Beban</option>
          </select>
        </div>
        <div class="input-group">
          <label>Status</label>
          <select id="filterStatus">
            <option value="">Semua Status</option>
            <option value="Aktif">Aktif</option>
            <option value="Nonaktif">Nonaktif</option>
          </select>
        </div>
        <button class="btn-blue" id="btnFilter">FILTER</button>
        <button id="btnReset" style="padding: 10px; background: #e2e8f0; border: none; border-radius: 8px; cursor:pointer;">RESET</button>
      </div>

      <div class="table-card">
        <p style="font-size: 12px; color: gray; margin-bottom: 10px;">Menampilkan <span id="jumlahData">0</span> akun</p>
        <table>
          <thead>
            <tr>
              <th>NO</th>
              <th>KODE AKUN</th>
              <th>NAMA AKUN</th>
              <th>TIPE</th>
              <th>STATUS</th>
              <th>AKSI</th>
            </tr>
          </thead>
          <tbody id="coaTableBody">
            <tr>
              <td colspan="6" class="empty-row">Memuat data...</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <div class="modal-wrap" id="coaModal">
    <div class="modal-box">
      <div class="modal-title">Tambah Akun COA</div>

      <div class="input-group" style="margin-bottom:12px;">
        <label>Kode Akun</label>
        <input type="text" id="kodeAkun" placeholder="Contoh: 1-101">
      </div>

      <div class="input-group" style="margin-bottom:12px;">
        <label>Nama Akun</label>
        <input type="text" id="namaAkun" placeholder="Contoh: Kas">
      </div>

      <div class="input-group" style="margin-bottom:12px;">
        <label>Tipe Akun</label>
        <select id="tipeAkun">
          <option value="">Pilih Tipe</option>
          <option value="Aset">Aset</option>
          <option value="Kewajiban">Kewajiban</option>
          <option value="Modal">Modal</option>
          <option value="Pendapatan">Pendapatan</option>
          <option value="Beban">Beban</option>
        </select>
      </div>

      <div class="input-group">
        <label>Status</label>
        <select id="statusAkun">
          <option value="Aktif">Aktif</option>
          <option value="Nonaktif">Nonaktif</option>
        </select>
      </div>

      <div class="modal-footer">
        <button class="btn-light" id="closeModalBtn">Batal</button>
        <button class="btn-blue" id="saveCoaBtn">Simpan</button>
      </div>
    </div>
  </div>

  <script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
    import { getAuth, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-auth.js";
    import {
      getFirestore,
      collection,
      addDoc,
      getDocs,
      deleteDoc,
      doc,
      serverTimestamp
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
    const auth = getAuth(app);
    const db = getFirestore(app);

    let semuaDataCoa = [];

    onAuthStateChanged(auth, (user) => {
      if (!user) {
        window.location.href = "index.php";
        return;
      }
      loadCOA();
    });

    const coaModal = document.getElementById("coaModal");
    const coaTableBody = document.getElementById("coaTableBody");

    document.getElementById("openModalBtn").onclick = () => {
      coaModal.style.display = "flex";
    };

    document.getElementById("closeModalBtn").onclick = () => {
      coaModal.style.display = "none";
      resetForm();
    };

    window.addEventListener("click", (e) => {
      if (e.target === coaModal) {
        coaModal.style.display = "none";
        resetForm();
      }
    });

    function resetForm() {
      document.getElementById("kodeAkun").value = "";
      document.getElementById("namaAkun").value = "";
      document.getElementById("tipeAkun").value = "";
      document.getElementById("statusAkun").value = "Aktif";
    }

    function getBadgeClass(tipe) {
      if (tipe === "Aset") return "badge badge-aset";
      if (tipe === "Kewajiban") return "badge badge-kewajiban";
      if (tipe === "Modal") return "badge badge-modal";
      if (tipe === "Pendapatan") return "badge badge-pendapatan";
      if (tipe === "Beban") return "badge badge-beban";
      return "badge";
    }

    async function loadCOA() {
      try {
        const snapshot = await getDocs(collection(db, "coa"));
        semuaDataCoa = [];

        snapshot.forEach((docSnap) => {
          semuaDataCoa.push({
            id: docSnap.id,
            ...docSnap.data()
          });
        });

        renderCOA(semuaDataCoa);
        updateSummaryCards(semuaDataCoa);
      } catch (error) {
        console.error("Gagal memuat COA:", error);
        coaTableBody.innerHTML = `<tr><td colspan="6" class="empty-row">Gagal memuat data COA.</td></tr>`;
      }
    }

    function renderCOA(data) {
      coaTableBody.innerHTML = "";
      document.getElementById("jumlahData").textContent = data.length;

      if (data.length === 0) {
        coaTableBody.innerHTML = `<tr><td colspan="6" class="empty-row">Belum ada data akun.</td></tr>`;
        return;
      }

      data.forEach((item, index) => {
        coaTableBody.innerHTML += `
          <tr>
            <td>${index + 1}</td>
            <td><strong>${item.kode || "-"}</strong></td>
            <td>${item.nama || "-"}</td>
            <td><span class="${getBadgeClass(item.tipe)}">${item.tipe || "-"}</span></td>
            <td><span class="badge badge-active">${item.status || "Aktif"}</span></td>
            <td>
              <button class="action-btn" data-id="${item.id}" title="Hapus">🗑️</button>
            </td>
          </tr>
        `;
      });

      document.querySelectorAll(".action-btn").forEach((btn) => {
        btn.addEventListener("click", async () => {
          const id = btn.getAttribute("data-id");
          const yakin = confirm("Yakin ingin menghapus akun ini?");
          if (!yakin) return;

          try {
            await deleteDoc(doc(db, "coa", id));
            loadCOA();
          } catch (error) {
            console.error("Gagal menghapus akun:", error);
            alert("Gagal menghapus akun.");
          }
        });
      });
    }

    function updateSummaryCards(data) {
      const hitung = (tipe) => data.filter(item => item.tipe === tipe).length;
      document.getElementById("countAset").textContent = hitung("Aset");
      document.getElementById("countKewajiban").textContent = hitung("Kewajiban");
      document.getElementById("countModal").textContent = hitung("Modal");
      document.getElementById("countPendapatan").textContent = hitung("Pendapatan");
      document.getElementById("countBeban").textContent = hitung("Beban");
    }

    document.getElementById("saveCoaBtn").onclick = async () => {
      const kode = document.getElementById("kodeAkun").value.trim();
      const nama = document.getElementById("namaAkun").value.trim();
      const tipe = document.getElementById("tipeAkun").value;
      const status = document.getElementById("statusAkun").value;

      if (!kode || !nama || !tipe) {
        alert("Kode, nama, dan tipe akun wajib diisi.");
        return;
      }

      try {
        await addDoc(collection(db, "coa"), {
          kode,
          nama,
          tipe,
          status,
          createdAt: serverTimestamp()
        });

        alert("Akun berhasil ditambahkan.");
        coaModal.style.display = "none";
        resetForm();
        loadCOA();
      } catch (error) {
        console.error("Gagal menambah akun:", error);
        alert("Gagal menambah akun.");
      }
    };

    document.getElementById("btnFilter").onclick = () => {
      const keyword = document.getElementById("searchAkun").value.toLowerCase().trim();
      const tipe = document.getElementById("filterTipe").value;
      const status = document.getElementById("filterStatus").value;

      const hasil = semuaDataCoa.filter((item) => {
        const cocokKeyword =
          (item.kode || "").toLowerCase().includes(keyword) ||
          (item.nama || "").toLowerCase().includes(keyword);

        const cocokTipe = !tipe || item.tipe === tipe;
        const cocokStatus = !status || item.status === status;

        return cocokKeyword && cocokTipe && cocokStatus;
      });

      renderCOA(hasil);
    };

    document.getElementById("btnReset").onclick = () => {
      document.getElementById("searchAkun").value = "";
      document.getElementById("filterTipe").value = "";
      document.getElementById("filterStatus").value = "";
      renderCOA(semuaDataCoa);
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