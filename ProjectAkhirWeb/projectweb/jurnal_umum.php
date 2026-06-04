<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jurnal Umum - SIKAS</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    :root { --sidebar-bg: #1e293b; --main-bg: #f8fafc; --accent: #3b82f6; --danger: #ef4444; }
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    body { display: flex; height: 100vh; background-color: var(--main-bg); color: #334155; }

    .sidebar { width: 260px; background: var(--sidebar-bg); color: white; display: flex; flex-direction: column; padding: 20px 0; }
    .menu-item { display: flex; align-items: center; padding: 12px 25px; color: #cbd5e1; text-decoration: none; font-size: 14px; }
    .menu-item.active { background: rgba(255, 255, 255, 0.1); border-left: 4px solid var(--accent); color: white; }
    .menu-label { font-size: 11px; color: #64748b; padding: 20px 25px 10px; text-transform: uppercase; letter-spacing: 1px; }

    .content { flex: 1; overflow-y: auto; display: flex; flex-direction: column; }
    .header { background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; }

    .filter-container { background: white; padding: 20px 30px; display: flex; gap: 15px; align-items: center; flex-wrap: wrap; }
    input[type="date"], select { padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; outline: none; }
    .btn-cari { background: var(--accent); color: white; border: none; padding: 8px 20px; border-radius: 6px; cursor: pointer; font-weight: 500; }

    .table-section { padding: 0 30px 30px; }
    .card-table { background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #f8fafc; text-align: left; padding: 15px 20px; font-size: 12px; color: #64748b; font-weight: 600; border-bottom: 1px solid #f1f5f9; }
    td { padding: 15px 20px; font-size: 13px; border-bottom: 1px solid #f1f5f9; }

    .badge-jenis { background: #dcfce7; color: #166534; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 500; }
    .badge-ref { background: #f1f5f9; color: #64748b; padding: 4px 12px; border-radius: 6px; font-size: 11px; }
    .btn-detail { background: #ebf5ff; color: var(--accent); border: 1px solid #bfdbfe; padding: 6px 16px; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 500; }
    .btn-detail:hover { background: var(--accent); color: white; }

    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: none; align-items: center; justify-content: center; z-index: 1000; }
    .modal-content { background: white; width: 600px; border-radius: 12px; overflow: hidden; animation: slideUp 0.3s ease; }
    .modal-header { background: #6366f1; color: white; padding: 20px; display: flex; justify-content: space-between; align-items: center; }
    .modal-body { padding: 25px; }
    .detail-info { margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #f1f5f9; }
    .detail-table { width: 100%; margin-top: 15px; }
    .detail-table th { background: none; border-bottom: 2px solid #f1f5f9; color: #1e293b; }
    .total-row { font-weight: 600; background: #f8fafc; }
    .modal-footer { padding: 15px 25px; border-top: 1px solid #f1f5f9; text-align: right; }
    .btn-kembali { background: #334155; color: white; border: none; padding: 8px 20px; border-radius: 6px; cursor: pointer; }

    .btn-back {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      margin: 20px 30px;
      width: fit-content;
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

    .empty-row {
      text-align: center;
      color: #64748b;
      padding: 30px;
    }

    @keyframes slideUp {
      from { transform: translateY(20px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }
  </style>
</head>
<body>

  <aside class="sidebar">
    <div class="menu-label">Transaksi</div>
    <a href="pembayaran_spp.php" class="menu-item">💳 &nbsp; Pembayaran SPP</a>
    <a href="pembayaran_gedung.php" class="menu-item">🏢 &nbsp; Pembayaran Gedung</a>
    <a href="pemasukan_lain.php" class="menu-item">⬆️ &nbsp; Pemasukan Lain</a>
    <a href="pengeluaran.php" class="menu-item">⬇️ &nbsp; Pengeluaran</a>
    <a href="jurnal_umum.php" class="menu-item active">📖 &nbsp; Jurnal Umum</a>
  </aside>

  <div class="content">
    <header class="header">
      <h2 style="font-size: 18px; font-weight: 600;">Jurnal Umum</h2>
    </header>

    <a href="pembayaran_spp.php" class="btn-back">← Kembali ke Menu Transaksi</a>

    <div class="filter-container">
      <input type="date" id="tglAwal">
      <input type="date" id="tglAkhir">
      <select id="jenisJurnal">
        <option value="">Semua Jenis</option>
        <option value="Umum">Umum</option>
        <option value="Penyesuaian">Penyesuaian</option>
      </select>
      <button class="btn-cari" id="btnFilter">Cari</button>
    </div>

    <section class="table-section">
      <div class="card-table">
        <table>
          <thead>
            <tr>
              <th>TANGGAL</th>
              <th>KETERANGAN</th>
              <th>JENIS</th>
              <th>REF</th>
              <th>DEBIT</th>
              <th>KREDIT</th>
              <th>AKSI</th>
            </tr>
          </thead>
          <tbody id="mainTableBody">
            <tr>
              <td colspan="7" class="empty-row">Memuat data jurnal...</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>
  </div>

  <div class="modal-overlay" id="modalDetail">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h3 id="modalTitle">Jurnal Umum</h3>
          <span style="font-size: 12px; opacity: 0.8;" id="modalDate">-</span>
        </div>
        <span class="badge-ref" style="background: rgba(255,255,255,0.2); color: white; border: none;" id="modalRef">Auto</span>
      </div>
      <div class="modal-body">
        <div class="detail-info">
          <p style="font-size: 12px; color: #64748b;">Keterangan:</p>
          <p style="font-weight: 500;" id="modalDesc">-</p>
        </div>

        <table class="detail-table">
          <thead>
            <tr>
              <th>Akun</th>
              <th style="text-align: right;">Debit</th>
              <th style="text-align: right;">Kredit</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td id="akunDebit">-</td>
              <td style="text-align: right;" id="valDebit">Rp 0</td>
              <td style="text-align: right;">-</td>
            </tr>
            <tr>
              <td id="akunKredit">-</td>
              <td style="text-align: right;">-</td>
              <td style="text-align: right;" id="valKredit">Rp 0</td>
            </tr>
            <tr class="total-row">
              <td>Total</td>
              <td style="text-align: right;" id="totalDebit">Rp 0</td>
              <td style="text-align: right;" id="totalKredit">Rp 0</td>
            </tr>
          </tbody>
        </table>

        <div style="margin-top: 20px; display: flex; justify-content: space-between; font-size: 11px; color: #94a3b8;">
          <span>Dibuat oleh: Admin</span>
          <span id="modalCreatedAt">-</span>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn-kembali" onclick="closeModal()">KEMBALI</button>
      </div>
    </div>
  </div>

  <script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
    import { getAuth, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-auth.js";
    import {
      getFirestore,
      collection,
      getDocs,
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
    const auth = getAuth(app);
    const db = getFirestore(app);

    let semuaJurnal = [];
    const tableBody = document.getElementById("mainTableBody");
    const modal = document.getElementById("modalDetail");

    function formatRupiah(angka) {
      return "Rp " + Number(angka || 0).toLocaleString("id-ID");
    }

    function formatTanggalIndonesia(value) {
      if (!value) return "-";
      return value;
    }

    function renderTable(data) {
      tableBody.innerHTML = "";

      if (data.length === 0) {
        tableBody.innerHTML = `<tr><td colspan="7" class="empty-row">Belum ada data jurnal.</td></tr>`;
        return;
      }

      data.forEach((item) => {
        const row = `
          <tr>
            <td>${item.tanggal || "-"}</td>
            <td>${item.keterangan || "-"}</td>
            <td><span class="badge-jenis">${item.jenis || "Umum"}</span></td>
            <td><span class="badge-ref">${item.ref || "Auto"}</span></td>
            <td>${formatRupiah(item.debit)}</td>
            <td>${formatRupiah(item.kredit)}</td>
            <td><button class="btn-detail" data-id="${item.id}">Detail</button></td>
          </tr>
        `;
        tableBody.insertAdjacentHTML("beforeend", row);
      });

      document.querySelectorAll(".btn-detail").forEach((btn) => {
        btn.addEventListener("click", () => {
          const id = btn.getAttribute("data-id");
          const data = semuaJurnal.find(item => item.id === id);
          if (data) openModal(data);
        });
      });
    }

    async function loadJurnal() {
  try {
    const snapshot = await getDocs(collection(db, "jurnal_umum"));

    semuaJurnal = [];
    snapshot.forEach((docSnap) => {
      semuaJurnal.push({
        id: docSnap.id,
        ...docSnap.data()
      });
    });

    renderTable(semuaJurnal);
  } catch (error) {
    console.error("Gagal memuat jurnal:", error);
    tableBody.innerHTML = `<tr><td colspan="7" class="empty-row">Gagal memuat data jurnal.</td></tr>`;
  }
}

    document.getElementById("btnFilter").addEventListener("click", () => {
      const tglAwal = document.getElementById("tglAwal").value;
      const tglAkhir = document.getElementById("tglAkhir").value;
      const jenis = document.getElementById("jenisJurnal").value;

      const hasil = semuaJurnal.filter((item) => {
        let cocokTanggal = true;
        let cocokJenis = true;

        if (tglAwal) {
          cocokTanggal = item.tanggalISO ? item.tanggalISO >= tglAwal : true;
        }

        if (cocokTanggal && tglAkhir) {
          cocokTanggal = item.tanggalISO ? item.tanggalISO <= tglAkhir : true;
        }

        if (jenis) {
          cocokJenis = (item.jenis || "Umum") === jenis;
        }

        return cocokTanggal && cocokJenis;
      });

      renderTable(hasil);
    });

    window.openModal = function(data) {
      document.getElementById("modalTitle").innerText = data.jenis || "Jurnal Umum";
      document.getElementById("modalDate").innerText = formatTanggalIndonesia(data.tanggal);
      document.getElementById("modalRef").innerText = data.ref || "Auto";
      document.getElementById("modalDesc").innerText = data.keterangan || "-";

      document.getElementById("akunDebit").innerHTML = `${data.akunDebit || "-"}<br><small style="color: #64748b;">${data.kodeDebit || ""}</small>`;
      document.getElementById("akunKredit").innerHTML = `${data.akunKredit || "-"}<br><small style="color: #64748b;">${data.kodeKredit || ""}</small>`;

      document.getElementById("valDebit").innerText = formatRupiah(data.debit);
      document.getElementById("valKredit").innerText = formatRupiah(data.kredit);
      document.getElementById("totalDebit").innerText = formatRupiah(data.debit);
      document.getElementById("totalKredit").innerText = formatRupiah(data.kredit);

      document.getElementById("modalCreatedAt").innerText = data.tanggal || "-";
      modal.style.display = "flex";
    };

    window.closeModal = function() {
      modal.style.display = "none";
    };

    window.onclick = function(event) {
      if (event.target === modal) closeModal();
    };

    onAuthStateChanged(auth, (user) => {
      if (!user) {
        window.location.href = "index.php";
        return;
      }
      loadJurnal();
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