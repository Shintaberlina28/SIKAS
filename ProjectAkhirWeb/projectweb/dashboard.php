<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard SIKAS - Administrator</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --sidebar-bg: #1e293b;
      --main-bg: #f1f5f9;
      --accent: #3b82f6;
      --text-gray: #64748b;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      display: flex;
      height: 100vh;
      background-color: var(--main-bg);
      color: #1e293b;
    }

    /* --- SIDEBAR --- */
    .sidebar {
      width: 260px;
      background: var(--sidebar-bg);
      color: white;
      display: flex;
      flex-direction: column;
      padding: 20px 0;
    }

    .logo-area {
      padding: 0 25px 30px;
      display: flex;
      align-items: center;
      gap: 12px;
      font-weight: 600;
      font-size: 20px;
    }

    .logo-icon {
      background: var(--accent);
      width: 35px;
      height: 35px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .menu-section {
      padding: 0 15px;
      margin-bottom: 25px;
    }

    .menu-label {
      font-size: 11px;
      text-transform: uppercase;
      color: #94a3b8;
      margin-bottom: 10px;
      padding-left: 10px;
      letter-spacing: 1px;
    }

    .menu-item {
      display: flex;
      align-items: center;
      padding: 12px 15px;
      color: #cbd5e1;
      text-decoration: none;
      border-radius: 8px;
      font-size: 14px;
      transition: 0.3s;
      margin-bottom: 5px;
    }

    .menu-item:hover, .menu-item.active {
      background: rgba(255, 255, 255, 0.1);
      color: white;
    }

    .menu-item.active {
      border-left: 4px solid var(--accent);
    }

    .user-profile-bottom {
      margin-top: auto;
      padding: 20px;
      background: #0f172a;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .avatar {
      width: 40px;
      height: 40px;
      background: var(--accent);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
    }

    /* --- MAIN CONTENT --- */
    .content {
      flex: 1;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
    }

    .header {
      background: white;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .main-padding {
      padding: 25px 30px;
    }

    /* --- CARDS STATS --- */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      margin-bottom: 30px;
    }

    .stat-card {
      background: white;
      padding: 20px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      gap: 15px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.02);
    }

    .stat-icon {
      width: 50px;
      height: 50px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 20px;
    }

    .stat-info span {
      font-size: 13px;
      color: var(--text-gray);
      display: block;
    }

    .stat-info h2 {
      font-size: 20px;
      margin-top: 2px;
    }

    /* --- TABLE SECTION --- */
    .table-container {
      background: white;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.02);
    }

    .table-container h3 {
      font-size: 16px;
      margin-bottom: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th {
      text-align: left;
      font-size: 12px;
      text-transform: uppercase;
      color: var(--text-gray);
      padding: 15px 10px;
      border-bottom: 1px solid #f1f5f9;
    }

    td {
      padding: 15px 10px;
      font-size: 13px;
      border-bottom: 1px solid #f1f5f9;
    }
    .menu-section a.menu-item {
  width: 100%;
  display: flex;
}
.menu-item {
  display: flex;
  align-items: center;
  padding: 12px 15px;
  line-height: 1;
}

.menu-item span {
  display: flex;
  align-items: center;
}
  </style>
</head>
<body>

  <aside class="sidebar">
    <div class="logo-area">
      <div class="logo-icon">S</div>
      <span>SIKAS</span>
    </div>

    <div class="menu-section">
      <a href="dashboard.php" class="menu-item active">🏠 Dashboard</a>
    </div>

    <div class="menu-section">
  <p class="menu-label">Master Data</p>
  <a href="coa.php" class="menu-item">📋 Chart of Account</a>
  <a href="siswa.php" class="menu-item">👥 Data Siswa</a>
  <a href="jenis_pembayaran.php" class="menu-item">📑 Jenis Pembayaran</a>
</div>

    <div class="menu-section">
      <p class="menu-label">Transaksi</p>
      <a href="pembayaran_spp.php" class="menu-item">💳 Pembayaran SPP</a>
      <a href="pembayaran_gedung.php" class="menu-item">🏢 Pembayaran Gedung</a>
      <a href="tunggakan_uang_gedung.php" class="menu-item">📌 Tunggakan Gedung</a> 
      <a href="pemasukan_lain.php" class="menu-item">⬆️ Pemasukan Lain</a>
      <a href="pengeluaran.php" class="menu-item">⬇️ Pengeluaran</a>
      <a href="jurnal_umum.php" class="menu-item">📖 Jurnal Umum</a>
    </div>

    <div class="menu-section">
      <a href="laporan_keuangan.php" class="menu-item" id="menuLaporan">
          📊
        Laporan Keuangan
      </a>
    </div>

    <div class="user-profile-bottom">
      <div class="avatar">A</div>
      <div>
        <div style="font-size: 14px; font-weight: 500;">Admin</div>
        <div style="font-size: 11px; color: #94a3b8;">Administrator</div>
      </div>
    </div>
  </aside>

  <main class="content">
    <header class="header">
      <div style="font-weight: 500;">Dashboard Administrator</div>
      <div style="display: flex; gap: 15px; align-items: center;">
        <span>🔔</span>
        <div style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
          <div class="avatar" style="width: 30px; height: 30px; font-size: 12px;">A</div>
          <span>Admin ▾</span>
        </div>
        <button onclick="logout()" style="border:none; background:none; cursor:pointer; font-size: 18px;">🚪</button>
      </div>
    </header>

    <div class="main-padding">
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon" style="background: #3b82f6;">👥</div>
          <div class="stat-info">
            <span>Total Siswa</span>
            <h2 id="countSiswa">0</h2>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon" style="background: #22c55e;">💰</div>
          <div class="stat-info">
            <span>Pembayaran Hari Ini</span>
            <h2 id="pembayaranHariIni">Rp 0</h2>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon" style="background: #6366f1;">📈</div>
          <div class="stat-info">
            <span>Pemasukan Bulan Ini</span>
           <h2 id="pemasukanBulan">Rp 0</h2>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon" style="background: #ef4444;">📉</div>
          <div class="stat-info">
            <span>Total Tunggakan</span> <h2 id="totalTunggakan">Rp 0</h2> </div>
        </div>
        </div>
      </div>

      <div class="table-container">
        <h3>Transaksi Pembayaran Terbaru</h3>
        <table>
          <thead>
            <tr>
              <th>No. Transaksi</th>
              <th>Tanggal</th>
              <th>Siswa</th>
              <th>Jenis</th>
              <th>Jumlah</th>
            </tr>
          </thead>
          <tbody id="listTransaksi">
            <tr>
              <td colspan="5" style="text-align: center; color: #94a3b8; padding: 30px;">Belum ada transaksi</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <script type="module">
  import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
  import { getAuth, signOut, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-auth.js";
  import { getFirestore, collection, getDocs } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-firestore.js";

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

  function formatRupiah(angka) {
    return "Rp " + Number(angka || 0).toLocaleString("id-ID");
  }

  async function loadStats() {
    try {
      const querySnapshot = await getDocs(collection(db, "siswa"));
      document.getElementById("countSiswa").innerText = querySnapshot.size;
    } catch (error) {
      console.error("Error loading stats:", error);
    }
  }

  // --- FUNGSI TAMBAHAN UNTUK TUNGGAKAN ---
  async function ambilJenisGedung() {
    const snapshot = await getDocs(collection(db, "jenis_pembayaran"));
    let nominalGedung = 0;
    snapshot.forEach((docSnap) => {
      const data = docSnap.data();
      if ((data.nama || "").toUpperCase().includes("GEDUNG")) {
        nominalGedung = Number(data.nominal || 0);
      }
    });
    return nominalGedung;
  }

  async function loadTunggakanDashboard() {
    try {
      const [siswaSnap, bayarSnap, nominalGedung] = await Promise.all([
        getDocs(collection(db, "siswa")),
        getDocs(collection(db, "pembayaran_gedung")),
        ambilJenisGedung()
      ]);

      const mapBayar = {};
      bayarSnap.forEach(d => {
        const data = d.data();
        mapBayar[data.nis] = (mapBayar[data.nis] || 0) + Number(data.jumlahBayar || 0);
      });

      let totalHutang = 0;
      siswaSnap.forEach(s => {
        const dataSiswa = s.data();
        const sisa = nominalGedung - (mapBayar[dataSiswa.nis] || 0);
        if (sisa > 0) totalHutang += sisa;
      });

      document.getElementById("totalTunggakan").innerText = formatRupiah(totalHutang);
    } catch (error) {
      console.error("Gagal hitung tunggakan:", error);
    }
  }
  // ---------------------------------------

  async function loadDashboardFromJurnal() {
    try {
      const snapshot = await getDocs(collection(db, "jurnal_umum"));

      let pembayaranHariIni = 0;
      let pemasukanBulanIni = 0;
      let pengeluaranBulanIni = 0;

      const listTransaksi = [];
      const todayISO = new Date().toISOString().split("T")[0];
      const bulanIni = new Date().getMonth();
      const tahunIni = new Date().getFullYear();

      snapshot.forEach((docSnap) => {
        const data = docSnap.data();

        const tanggalISO = data.tanggalISO || "";
        let tanggalObj = null;

        if (tanggalISO) {
          tanggalObj = new Date(tanggalISO);
        }

        const debit = Number(data.debit || 0);
        const kredit = Number(data.kredit || 0);

        // pembayaran hari ini = jurnal hari ini
        if (tanggalISO === todayISO) {
          pembayaranHariIni += debit;
        }

        // bulan ini
        if (tanggalObj && !isNaN(tanggalObj)) {
          if (tanggalObj.getMonth() === bulanIni && tanggalObj.getFullYear() === tahunIni) {
            // pemasukan = akun kredit pendapatan
            if ((data.akunKredit || "").toLowerCase().includes("pendapatan")) {
              pemasukanBulanIni += kredit;
            }

            // pengeluaran = akun debit beban
            if ((data.akunDebit || "").toLowerCase().includes("beban")) {
              pengeluaranBulanIni += debit;
            }
          }
        }

        listTransaksi.push({
          tanggal: data.tanggal || "-",
          keterangan: data.keterangan || "-",
          jenis: data.akunKredit || data.jenis || "-",
          jumlah: debit || kredit || 0,
          tanggalISO: tanggalISO || "0000-00-00"
        });
      });

      document.getElementById("pembayaranHariIni").innerText = formatRupiah(pembayaranHariIni);
      document.getElementById("pemasukanBulan").innerText = formatRupiah(pemasukanBulanIni);

      // urutkan transaksi terbaru
      listTransaksi.sort((a, b) => b.tanggalISO.localeCompare(a.tanggalISO));

      const tbody = document.getElementById("listTransaksi");
      tbody.innerHTML = "";

      if (listTransaksi.length === 0) {
        tbody.innerHTML = `
          <tr>
            <td colspan="5" style="text-align: center; color: #94a3b8; padding: 30px;">
              Belum ada transaksi
            </td>
          </tr>
        `;
        return;
      }

      listTransaksi.slice(0, 8).forEach((item, index) => {
        tbody.innerHTML += `
          <tr>
            <td>TRX-${index + 1}</td>
            <td>${item.tanggal}</td>
            <td>${item.keterangan}</td>
            <td>${item.jenis}</td>
            <td>${formatRupiah(item.jumlah)}</td>
          </tr>
        `;
      });
    } catch (error) {
      console.error("Error load dashboard from jurnal:", error);
    }
  }

  window.logout = function() {
    signOut(auth).then(() => window.location.href = "index.php");
  };

  onAuthStateChanged(auth, async (user) => {
    if (!user) {
      window.location.href = "index.php";
      return;
    }

    await loadStats();
    await loadDashboardFromJurnal();
    await loadTunggakanDashboard();
  });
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