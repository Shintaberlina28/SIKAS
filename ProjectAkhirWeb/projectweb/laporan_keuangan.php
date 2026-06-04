
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan Keuangan - SIKAS</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --sidebar-bg: #1e293b;
      --main-bg: #f8fafc;
      --accent: #3b82f6;
      --success: #16a34a;
      --danger: #dc2626;
      --warning: #f59e0b;
      --purple: #7c3aed;
      --text-gray: #64748b;
      --card-bg: #ffffff;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      display: flex;
      min-height: 100vh;
      background: var(--main-bg);
      color: #1e293b;
    }

    .sidebar {
      width: 260px;
      background: var(--sidebar-bg);
      color: white;
      padding: 20px 0;
      flex-shrink: 0;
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
      margin-bottom: 5px;
      transition: 0.2s;
    }

    .menu-item:hover,
    .menu-item.active {
      background: rgba(255, 255, 255, 0.1);
      color: white;
    }

    .menu-item.active {
      border-left: 4px solid var(--accent);
    }

    .content {
      flex: 1;
      overflow-y: auto;
    }

    .header {
      background: white;
      padding: 15px 30px;
      border-bottom: 1px solid #e2e8f0;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .main-padding {
      padding: 25px 30px;
    }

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
      background: #cbd5e1;
      transform: translateX(-2px);
    }

    .filter-box {
      background: white;
      border-radius: 14px;
      padding: 18px;
      margin-bottom: 24px;
      display: flex;
      gap: 12px;
      align-items: end;
      flex-wrap: wrap;
      box-shadow: 0 4px 10px rgba(0,0,0,0.04);
    }

    .input-group {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .input-group label {
      font-size: 12px;
      color: var(--text-gray);
    }

    input[type="date"] {
      padding: 10px 12px;
      border: 1px solid #dbe3ee;
      border-radius: 8px;
      outline: none;
      min-width: 180px;
    }

    .btn-filter {
      background: var(--accent);
      color: white;
      border: none;
      padding: 10px 18px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
    }

    .btn-reset {
      background: #e2e8f0;
      color: #1e293b;
      border: none;
      padding: 10px 18px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
    }

    .summary-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 18px;
      margin-bottom: 24px;
    }

    .summary-card {
      background: var(--card-bg);
      border-radius: 16px;
      padding: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.04);
    }

    .summary-card p {
      font-size: 13px;
      color: var(--text-gray);
      margin-bottom: 8px;
    }

    .summary-card h2 {
      font-size: 28px;
      font-weight: 700;
    }

    .green { color: var(--success); }
    .red { color: var(--danger); }
    .blue { color: var(--accent); }

    .detail-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 18px;
      margin-bottom: 24px;
    }

    .mini-card {
      background: white;
      border-radius: 14px;
      padding: 18px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.04);
      border-left: 5px solid #ddd;
    }

    .mini-card.spp { border-left-color: var(--accent); }
    .mini-card.gedung { border-left-color: var(--purple); }
    .mini-card.lain { border-left-color: var(--success); }
    .mini-card.beban { border-left-color: var(--danger); }

    .mini-card p {
      font-size: 13px;
      color: var(--text-gray);
      margin-bottom: 8px;
    }

    .mini-card h3 {
      font-size: 22px;
      font-weight: 700;
    }

    .table-card {
      background: white;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0,0,0,0.04);
    }

    .table-header {
      padding: 18px 20px;
      border-bottom: 1px solid #f1f5f9;
      font-weight: 600;
      font-size: 16px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th {
      text-align: left;
      font-size: 11px;
      text-transform: uppercase;
      color: #64748b;
      padding: 15px 20px;
      background: #fcfcfd;
      border-bottom: 1px solid #f1f5f9;
      letter-spacing: 0.5px;
    }

    td {
      padding: 15px 20px;
      font-size: 13px;
      border-bottom: 1px solid #f1f5f9;
      vertical-align: top;
    }

    .badge {
      display: inline-block;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 11px;
      font-weight: 600;
    }

    .badge-pendapatan {
      background: #dcfce7;
      color: #166534;
    }

    .badge-beban {
      background: #fee2e2;
      color: #991b1b;
    }

    .empty-row {
      text-align: center;
      color: #64748b;
      padding: 28px;
    }

    .btn-print-laporan {
      background: #000000;
      color: #ffffff;
      text-decoration: none;
      padding: 10px 20px;
      border-radius: 6px;
      font-weight: 600;
      font-size: 13px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: background 0.2s;
    }
    .btn-print-laporan:hover {
      background: #222222;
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
      <p class="menu-label">LAPORAN & TRANSAKSI</p>
      <a href="laporan_keuangan.php?role=bendahara" class="menu-item active">📊 Laporan Keuangan</a>
      <a href="pembayaran_spp.php?role=bendahara" class="menu-item">💳 Pembayaran SPP</a>
      <a href="pembayaran_gedung.php?role=bendahara" class="menu-item">🏢 Pembayaran Gedung</a>
      <a href="tunggakan_uang_gedung.php?role=bendahara" class="menu-item">📌 Tunggakan Uang Gedung</a>
    </div>
  </aside>

  <main class="content">
    <header class="header">
      <div>
        <div style="font-weight: 600;">Laporan Keuangan</div>
        <div style="font-size: 13px; color: #64748b;" id="subHeaderKet">Sesi Terautentikasi: Hak Akses Bendahara Sekolah</div>
      </div>
      <button class="btn-print-laporan" id="btnGoToPrint">📷 CETAK LAPORAN</button>
    </header>

    <div class="main-padding">
      <div class="filter-box">
        <div class="input-group">
          <label>Tanggal Awal</label>
          <input type="date" id="tglAwal">
        </div>
        <div class="input-group">
          <label>Tanggal Akhir</label>
          <input type="date" id="tglAkhir">
        </div>
        <button class="btn-filter" id="btnFilter">Terapkan</button>
        <button class="btn-reset" id="btnReset">Reset</button>
      </div>

      <div class="summary-grid">
        <div class="summary-card">
          <p>Total Pemasukan</p>
          <h2 class="green" id="totalMasuk">Rp 0</h2>
        </div>

        <div class="summary-card">
          <p>Total Pengeluaran</p>
          <h2 class="red" id="totalKeluar">Rp 0</h2>
        </div>

        <div class="summary-card">
          <p>Saldo Akhir</p>
          <h2 class="blue" id="saldo">Rp 0</h2>
        </div>
      </div>

      <div class="detail-grid">
        <div class="mini-card spp">
          <p>Pendapatan SPP</p>
          <h3 id="totalSPP">Rp 0</h3>
        </div>

        <div class="mini-card gedung">
          <p>Pendapatan Gedung</p>
          <h3 id="totalGedung">Rp 0</h3>
        </div>

        <div class="mini-card lain">
          <p>Pemasukan Lain</p>
          <h3 id="totalLain">Rp 0</h3>
        </div>

        <div class="mini-card beban">
          <p>Total Beban</p>
          <h3 id="totalBeban">Rp 0</h3>
        </div>
      </div>

      <div class="table-card">
        <div class="table-header">Detail Transaksi Jurnal</div>
        <table>
          <thead>
            <tr>
              <th>Tanggal</th>
              <th>Keterangan</th>
              <th>Akun Debit</th>
              <th>Akun Kredit</th>
              <th>Debit</th>
              <th>Kredit</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody id="laporanBody">
            <tr>
              <td colspan="7" class="empty-row">Memuat data laporan...</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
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
    const db = getFirestore(app);

    let semuaJurnal = [];

    function rupiah(x) {
      return "Rp " + Number(x || 0).toLocaleString("id-ID");
    }

    function renderLaporan(data) {
      let pemasukan = 0;
      let pengeluaran = 0;
      let spp = 0;
      let gedung = 0;
      let lain = 0;
      let beban = 0;

      const tbody = document.getElementById("laporanBody");
      tbody.innerHTML = "";

      if (data.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7" class="empty-row">Belum ada data laporan.</td></tr>`;
      }

      data.forEach((item) => {
        const akunDebit = (item.akunDebit || "");
        const akunKredit = (item.akunKredit || "");
        const debit = Number(item.debit || 0);
        const kredit = Number(item.kredit || 0);

        if (akunKredit.toLowerCase().includes("pendapatan")) {
          pemasukan += kredit;
        }

        if (akunDebit.toLowerCase().includes("beban")) {
          pengeluaran += debit;
          beban += debit;
        }

        if (akunKredit.toLowerCase().includes("spp")) {
          spp += kredit;
        }

        if (akunKredit.toLowerCase().includes("gedung")) {
          gedung += kredit;
        }

        if (
          akunKredit.toLowerCase().includes("pendapatan") &&
          !akunKredit.toLowerCase().includes("spp") &&
          !akunKredit.toLowerCase().includes("gedung")
        ) {
          lain += kredit;
        }

        const statusClass = akunKredit.toLowerCase().includes("pendapatan")
          ? "badge badge-pendapatan"
          : "badge badge-beban";

        const statusText = akunKredit.toLowerCase().includes("pendapatan")
          ? "Pemasukan"
          : "Pengeluaran";

        tbody.innerHTML += `
          <tr>
            <td>${item.tanggal || "-"}</td>
            <td>${item.keterangan || "-"}</td>
            <td>${item.akunDebit || "-"}</td>
            <td>${item.akunKredit || "-"}</td>
            <td>${rupiah(debit)}</td>
            <td>${rupiah(kredit)}</td>
            <td><span class="${statusClass}">${statusText}</span></td>
          </tr>
        `;
      });

      const saldo = pemasukan - pengeluaran;

      document.getElementById("totalMasuk").innerText = rupiah(pemasukan);
      document.getElementById("totalKeluar").innerText = rupiah(pengeluaran);
      document.getElementById("saldo").innerText = rupiah(saldo);
      document.getElementById("totalSPP").innerText = rupiah(spp);
      document.getElementById("totalGedung").innerText = rupiah(gedung);
      document.getElementById("totalLain").innerText = rupiah(lain);
      document.getElementById("totalBeban").innerText = rupiah(beban);
    }

    async function loadLaporan() {
      try {
        const snapshot = await getDocs(collection(db, "jurnal_umum"));
        semuaJurnal = [];

        snapshot.forEach((docSnap) => {
          semuaJurnal.push({
            id: docSnap.id,
            ...docSnap.data()
          });
        });

        renderLaporan(semuaJurnal);
      } catch (error) {
        console.error("Gagal load laporan:", error);
        document.getElementById("laporanBody").innerHTML =
          `<tr><td colspan="7" class="empty-row">Gagal memuat laporan.</td></tr>`;
      }
    }

    document.getElementById("btnFilter").addEventListener("click", () => {
      const tglAwal = document.getElementById("tglAwal").value;
      const tglAkhir = document.getElementById("tglAkhir").value;

      const hasil = semuaJurnal.filter((item) => {
        const tgl = item.tanggalISO || "";
        let cocok = true;

        if (tglAwal) cocok = tgl >= tglAwal;
        if (cocok && tglAkhir) cocok = tgl <= tglAkhir;

        return cocok;
      });

      renderLaporan(hasil);
    });

    document.getElementById("btnReset").addEventListener("click", () => {
      document.getElementById("tglAwal").value = "";
      document.getElementById("tglAkhir").value = "";
      renderLaporan(semuaJurnal);
    });

    document.getElementById("btnGoToPrint").addEventListener("click", () => {
      const tglAwal = document.getElementById("tglAwal").value;
      const tglAkhir = document.getElementById("tglAkhir").value;
      window.open(`cetak_laporan.php?tglAwal=${tglAwal}&tglAkhir=${tglAkhir}`, '_blank');
    });

    loadLaporan();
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

```