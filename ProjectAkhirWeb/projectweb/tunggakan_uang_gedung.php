<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tunggakan Uang Gedung - SIKAS</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

  <style>
    :root {
      --sidebar-bg: #1e293b;
      --main-bg: #f8fafc;
      --accent: #3b82f6;
      --success: #22c55e;
      --danger: #ef4444;
      --warning: #f59e0b;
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
    }

    .sidebar {
      width: 260px;
      background: var(--sidebar-bg);
      color: white;
      display: flex;
      flex-direction: column;
      padding: 20px 0;
    }

    .menu-section {
      padding: 0 15px;
      margin-bottom: 25px;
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
    }

    .menu-item.active {
      background: rgba(255, 255, 255, 0.1);
      color: white;
      border-left: 4px solid var(--accent);
    }

    .content {
      flex: 1;
      overflow-y: auto;
    }

    .header {
      background: white;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      border-bottom: 1px solid #e2e8f0;
      align-items: center;
    }

    .main-padding {
      padding: 25px 30px;
    }

    .summary-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 16px;
      margin-bottom: 25px;
    }

    .summary-card {
      background: white;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }

    .summary-card p {
      font-size: 13px;
      color: #64748b;
      margin-bottom: 8px;
    }

    .summary-card h2 {
      font-size: 24px;
      color: #0f172a;
    }

    .ai-summary-card {
      border-left: 5px solid #6366f1;
    }

    .ai-note {
      font-size: 11px;
      color: #64748b;
      margin-top: 6px;
      line-height: 1.5;
    }

    .table-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.05);
      overflow-x: auto;
    }

    table {
      width: 100%;
      min-width: 1150px;
      border-collapse: collapse;
    }

    th {
      text-align: left;
      font-size: 11px;
      color: #64748b;
      padding: 15px 20px;
      background: #fcfcfd;
      border-bottom: 1px solid #f1f5f9;
      white-space: nowrap;
    }

    td {
      padding: 15px 20px;
      font-size: 13px;
      border-bottom: 1px solid #f1f5f9;
      vertical-align: top;
    }

    .status-lunas {
      background: #dcfce7;
      color: #15803d;
      padding: 4px 10px;
      border-radius: 6px;
      font-size: 11px;
      font-weight: 600;
      display: inline-block;
      white-space: nowrap;
    }

    .status-belum {
      background: #fef3c7;
      color: #b45309;
      padding: 4px 10px;
      border-radius: 6px;
      font-size: 11px;
      font-weight: 600;
      display: inline-block;
      white-space: nowrap;
    }

    .status-belum-bayar {
      background: #fee2e2;
      color: #b91c1c;
      padding: 4px 10px;
      border-radius: 6px;
      font-size: 11px;
      font-weight: 600;
      display: inline-block;
      white-space: nowrap;
    }

    .ai-category {
      padding: 5px 10px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 700;
      display: inline-block;
      white-space: nowrap;
    }

    .ai-lunas {
      background: #dcfce7;
      color: #15803d;
    }

    .ai-ringan {
      background: #dbeafe;
      color: #1d4ed8;
    }

    .ai-sedang {
      background: #fef3c7;
      color: #b45309;
    }

    .ai-berat {
      background: #fee2e2;
      color: #b91c1c;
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

    .filter-bar {
      display: flex;
      gap: 12px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }

    .filter-bar input,
    .filter-bar select {
      padding: 10px 12px;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      min-width: 220px;
      outline: none;
      background: white;
    }

    .empty-state {
      text-align: center;
      padding: 30px;
      color: #64748b;
    }

    .btn-reminder {
      background: #2563eb;
      color: white;
      border: none;
      padding: 8px 10px;
      border-radius: 8px;
      font-size: 12px;
      cursor: pointer;
      transition: all 0.2s ease;
      white-space: nowrap;
    }

    .btn-reminder:hover:not(:disabled) {
      background: #1d4ed8;
      transform: translateY(-1px);
    }

    .btn-reminder:disabled {
      background: #94a3b8;
      cursor: not-allowed;
      transform: none;
    }

    .email-wali {
      color: #2563eb;
      font-size: 12px;
      word-break: break-word;
    }

    .btn-reminder-all {
      background: #16a34a;
      color: white;
      border: none;
      padding: 10px 14px;
      border-radius: 8px;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
      white-space: nowrap;
    }

    .btn-reminder-all:hover:not(:disabled) {
      background: #15803d;
      transform: translateY(-1px);
    }

    .btn-reminder-all:disabled {
      background: #94a3b8;
      cursor: not-allowed;
      transform: none;
    }

    .progress-email {
      font-size: 12px;
      color: #475569;
      align-self: center;
    }

  </style>
</head>

<body>
  <aside class="sidebar">
    <div class="menu-section">
      <a href="dashboard.php" class="menu-item">🏠 Dashboard</a>
    </div>

    <div class="menu-section">
      <p style="font-size: 11px; color: #94a3b8; margin-bottom: 10px; padding-left: 10px;">TRANSAKSI</p>
      <a href="pembayaran_spp.php" class="menu-item">💳 Pembayaran SPP</a>
      <a href="pembayaran_gedung.php" class="menu-item">🏢 Pembayaran Gedung</a>
      <a href="tunggakan_uang_gedung.php" class="menu-item active">📌 Tunggakan Gedung</a>
      <a href="pemasukan_lain.php" class="menu-item">⬆️ Pemasukan Lain</a>
      <a href="pengeluaran.php" class="menu-item">⬇️ Pengeluaran</a>
      <a href="jurnal_umum.php" class="menu-item">📖 Jurnal Umum</a>
    </div>
  </aside>

  <main class="content">
    <header class="header">
      <div style="font-weight: 500;">Data Tunggakan Uang Gedung</div>
      <div style="font-size: 13px; color: #64748b;">Otomatis dari data siswa dan pembayaran</div>
    </header>

    <div class="main-padding">
      <a href="pembayaran_spp.php" class="btn-back">← Kembali ke Menu Transaksi</a>

      <div class="summary-grid">
        <div class="summary-card">
          <p>Total Siswa</p>
          <h2 id="totalSiswa">0</h2>
        </div>

        <div class="summary-card">
          <p>Belum Lunas</p>
          <h2 id="totalBelumLunas">0</h2>
        </div>

        <div class="summary-card">
          <p>Total Tunggakan</p>
          <h2 id="totalTunggakan">Rp 0</h2>
        </div>

        <div class="summary-card ai-summary-card">
          <p>Kategori Tunggakan</p>
          <h2 id="aiKategoriRingkas">0 Berat</h2>
          <div class="ai-note" id="aiKategoriDetail">
            Ringan: 0 | Sedang: 0 | Berat: 0
          </div>
        </div>
      </div>

      <div class="filter-bar">
        <input type="text" id="searchInput" placeholder="Cari nama atau NIS...">

        <select id="filterStatus">
          <option value="SEMUA">Semua Status</option>
          <option value="BELUM BAYAR">Belum Bayar</option>
          <option value="BELUM LUNAS">Belum Lunas</option>
          <option value="LUNAS">Lunas</option>
        </select>

        <select id="filterKategori">
          <option value="SEMUA">Semua Kategori</option>
          <option value="RINGAN">Ringan</option>
          <option value="SEDANG">Sedang</option>
          <option value="BERAT">Berat</option>
          <option value="LUNAS">Lunas</option>
        </select>

        <button type="button" id="btnKirimSemua" class="btn-reminder-all">📧 Kirim Email ke Semua</button>
        <span id="emailProgress" class="progress-email"></span>
      </div>

      <div class="table-card">
        <table>
          <thead>
            <tr>
              <th>NIS</th>
              <th>NAMA SISWA</th>
              <th>EMAIL WALI</th>
              <th>JENIS PEMBAYARAN</th>
              <th>TOTAL TAGIHAN</th>
              <th>SUDAH DIBAYAR</th>
              <th>SISA TUNGGAKAN</th>
              <th>STATUS</th>
              <th>KATEGORI</th>
              <th>REMINDER</th>
            </tr>
          </thead>

          <tbody id="tunggakanTableBody">
            <tr>
              <td colspan="10" style="text-align:center; padding:20px;">Memuat data...</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
    import {
      getFirestore,
      collection,
      getDocs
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

    const tableBody = document.getElementById("tunggakanTableBody");
    const searchInput = document.getElementById("searchInput");
    const filterStatus = document.getElementById("filterStatus");
    const filterKategori = document.getElementById("filterKategori");
    const btnKirimSemua = document.getElementById("btnKirimSemua");
    const emailProgress = document.getElementById("emailProgress");

    let semuaData = [];

    function formatRupiah(angka) {
      return "Rp " + Number(angka || 0).toLocaleString("id-ID");
    }

    function escapeHTML(value) {
      return String(value ?? "-")
        .replaceAll("&", "&amp;")
        .replaceAll("<", "&lt;")
        .replaceAll(">", "&gt;")
        .replaceAll('"', "&quot;")
        .replaceAll("'", "&#039;");
    }

    function hitungKategoriAI(totalTagihan, sisaTunggakan, status) {
      if (status === "LUNAS" || sisaTunggakan <= 0) {
        return {
          label: "LUNAS",
          className: "ai-lunas",
          urutan: 1
        };
      }

      const persen = totalTagihan > 0 ? (sisaTunggakan / totalTagihan) * 100 : 0;

      if (persen <= 30) {
        return {
          label: "RINGAN",
          className: "ai-ringan",
          urutan: 2
        };
      }

      if (persen <= 60) {
        return {
          label: "SEDANG",
          className: "ai-sedang",
          urutan: 3
        };
      }

      return {
        label: "BERAT",
        className: "ai-berat",
        urutan: 4
      };
    }

    async function ambilJenisGedung() {
      const snapshot = await getDocs(collection(db, "jenis_pembayaran"));
      let jenisGedung = null;

      snapshot.forEach((docSnap) => {
        const data = docSnap.data();
        const nama = (data.nama || "").toUpperCase();

        if (nama.includes("GEDUNG") && !jenisGedung) {
          jenisGedung = {
            nama: data.nama || "Uang Gedung",
            nominal: Number(data.nominal || 0)
          };
        }
      });

      return jenisGedung;
    }

    async function loadTunggakan() {
      try {
        tableBody.innerHTML = `
          <tr>
            <td colspan="10" style="text-align:center; padding:20px;">Memuat data...</td>
          </tr>
        `;

        const [siswaSnapshot, pembayaranSnapshot, jenisGedung] = await Promise.all([
          getDocs(collection(db, "siswa")),
          getDocs(collection(db, "pembayaran_gedung")),
          ambilJenisGedung()
        ]);

        if (!jenisGedung) {
          tableBody.innerHTML = `
            <tr>
              <td colspan="10" class="empty-state">
                Jenis pembayaran uang gedung belum ada di collection jenis_pembayaran.
              </td>
            </tr>
          `;

          document.getElementById("totalSiswa").innerText = "0";
          document.getElementById("totalBelumLunas").innerText = "0";
          document.getElementById("totalTunggakan").innerText = "Rp 0";
          document.getElementById("aiKategoriRingkas").innerText = "0 Berat";
          document.getElementById("aiKategoriDetail").innerText = "Ringan: 0 | Sedang: 0 | Berat: 0";
          return;
        }

        const mapPembayaran = {};

        pembayaranSnapshot.forEach((docSnap) => {
          const data = docSnap.data();
          const nis = data.nis || "";
          const jumlah = Number(data.jumlahBayar || 0);

          if (!mapPembayaran[nis]) {
            mapPembayaran[nis] = 0;
          }

          mapPembayaran[nis] += jumlah;
        });

        semuaData = [];

        siswaSnapshot.forEach((docSnap) => {
          const siswa = docSnap.data();

          const nis = siswa.nis || "-";
          const nama = siswa.nama || "-";
          const emailWali = siswa.emailWali || siswa.email || "";
          const totalTagihan = Number(jenisGedung.nominal || 0);
          const totalBayar = Number(mapPembayaran[nis] || 0);
          const sisaTunggakan = Math.max(totalTagihan - totalBayar, 0);

          let status = "BELUM BAYAR";

          if (totalBayar > 0 && sisaTunggakan > 0) {
            status = "BELUM LUNAS";
          } else if (sisaTunggakan === 0 && totalTagihan > 0) {
            status = "LUNAS";
          }

          const kategoriAI = hitungKategoriAI(totalTagihan, sisaTunggakan, status);

          semuaData.push({
            nis,
            nama,
            emailWali,
            jenisPembayaran: jenisGedung.nama,
            totalTagihan,
            totalBayar,
            sisaTunggakan,
            status,
            kategoriAI: kategoriAI.label,
            kategoriClass: kategoriAI.className,
            kategoriUrutan: kategoriAI.urutan
          });
        });

        renderTable();
        updateSummary();

      } catch (error) {
        console.error("Gagal memuat data tunggakan:", error);

        tableBody.innerHTML = `
          <tr>
            <td colspan="10" class="empty-state">
              Gagal memuat data tunggakan.
            </td>
          </tr>
        `;
      }
    }

    function updateSummary() {
      const totalSiswa = semuaData.length;
      const totalBelumLunas = semuaData.filter(item => item.status !== "LUNAS").length;
      const totalTunggakan = semuaData.reduce((sum, item) => sum + item.sisaTunggakan, 0);

      const totalRingan = semuaData.filter(item => item.kategoriAI === "RINGAN").length;
      const totalSedang = semuaData.filter(item => item.kategoriAI === "SEDANG").length;
      const totalBerat = semuaData.filter(item => item.kategoriAI === "BERAT").length;

      document.getElementById("totalSiswa").innerText = totalSiswa;
      document.getElementById("totalBelumLunas").innerText = totalBelumLunas;
      document.getElementById("totalTunggakan").innerText = formatRupiah(totalTunggakan);

      document.getElementById("aiKategoriRingkas").innerText = totalBerat + " Berat";
      document.getElementById("aiKategoriDetail").innerText =
        "Ringan: " + totalRingan + " | Sedang: " + totalSedang + " | Berat: " + totalBerat;
    }

    function renderTable() {
      const keyword = searchInput.value.toLowerCase().trim();
      const statusFilter = filterStatus.value;
      const kategoriFilter = filterKategori.value;

      let dataFilter = semuaData.filter(item => {
        const cocokKeyword =
          item.nama.toLowerCase().includes(keyword) ||
          item.nis.toLowerCase().includes(keyword);

        const cocokStatus =
          statusFilter === "SEMUA" || item.status === statusFilter;

        const cocokKategori =
          kategoriFilter === "SEMUA" || item.kategoriAI === kategoriFilter;

        return cocokKeyword && cocokStatus && cocokKategori;
      });

      // AI sorting:
      // Lunas paling atas, ringan, sedang, dan berat otomatis paling bawah.
      dataFilter.sort((a, b) => {
        if (a.kategoriUrutan !== b.kategoriUrutan) {
          return a.kategoriUrutan - b.kategoriUrutan;
        }

        return b.sisaTunggakan - a.sisaTunggakan;
      });

      tableBody.innerHTML = "";

      if (dataFilter.length === 0) {
        tableBody.innerHTML = `
          <tr>
            <td colspan="10" class="empty-state">Tidak ada data yang cocok.</td>
          </tr>
        `;
        return;
      }

      dataFilter.forEach((item) => {
        let badgeClass = "status-belum-bayar";

        if (item.status === "BELUM LUNAS") {
          badgeClass = "status-belum";
        }

        if (item.status === "LUNAS") {
          badgeClass = "status-lunas";
        }

        const emailWaliText = item.emailWali
          ? `<span class="email-wali">${escapeHTML(item.emailWali)}</span>`
          : `<span style="color:#dc2626; font-size:12px;">Belum diisi</span>`;

        const tombolReminder = item.status === "LUNAS"
          ? `<button class="btn-reminder" disabled>Lunas</button>`
          : `<button class="btn-reminder" data-nis="${escapeHTML(item.nis)}" ${item.emailWali ? "" : 'disabled title="Email wali belum diisi"'}>📧 Kirim</button>`;

        const row = `
          <tr>
            <td>${escapeHTML(item.nis)}</td>
            <td><b>${escapeHTML(item.nama)}</b></td>
            <td>${emailWaliText}</td>
            <td>${escapeHTML(item.jenisPembayaran)}</td>
            <td>${formatRupiah(item.totalTagihan)}</td>
            <td style="color:#059669; font-weight:600;">${formatRupiah(item.totalBayar)}</td>
            <td style="color:#dc2626; font-weight:600;">${formatRupiah(item.sisaTunggakan)}</td>
            <td><span class="${badgeClass}">${escapeHTML(item.status)}</span></td>
            <td>
              <span class="ai-category ${item.kategoriClass}">
                ${escapeHTML(item.kategoriAI)}
              </span>
            </td>
            <td>${tombolReminder}</td>
          </tr>
        `;

        tableBody.insertAdjacentHTML("beforeend", row);
      });

      document.querySelectorAll(".btn-reminder[data-nis]").forEach((btn) => {
        btn.addEventListener("click", () => {
          const nis = btn.getAttribute("data-nis");
          const item = semuaData.find((data) => data.nis === nis);
          kirimReminder(item, btn);
        });
      });
    }



    function dataYangBisaDikirim() {
      return semuaData.filter(item =>
        item.status !== "LUNAS" &&
        item.emailWali &&
        item.sisaTunggakan > 0
      );
    }

    async function kirimReminderSemua() {
      const daftarKirim = dataYangBisaDikirim();

      if (daftarKirim.length === 0) {
        alert("Tidak ada data tunggakan yang bisa dikirim. Pastikan status belum lunas dan email wali sudah diisi.");
        return;
      }

      const yakin = confirm(`Kirim reminder otomatis ke ${daftarKirim.length} wali murid?`);
      if (!yakin) return;

      const teksAwal = btnKirimSemua.innerText;
      btnKirimSemua.disabled = true;
      btnKirimSemua.innerText = "Mengirim...";
      emailProgress.innerText = `Mulai mengirim 0/${daftarKirim.length}`;

      let berhasil = 0;
      let gagal = 0;
      const gagalDetail = [];

      for (let i = 0; i < daftarKirim.length; i++) {
        const item = daftarKirim[i];
        emailProgress.innerText = `Mengirim ${i + 1}/${daftarKirim.length}: ${item.nama}`;

        try {
          const response = await fetch("kirim_reminder.php", {
            method: "POST",
            headers: {
              "Content-Type": "application/json"
            },
            body: JSON.stringify({
              nis: item.nis,
              nama: item.nama,
              emailWali: item.emailWali,
              jenisPembayaran: item.jenisPembayaran,
              totalTagihan: item.totalTagihan,
              totalBayar: item.totalBayar,
              sisaTunggakan: item.sisaTunggakan,
              status: item.status,
              kategoriAI: item.kategoriAI
            })
          });

          const result = await response.json();

          if (!response.ok || !result.success) {
            throw new Error(result.message || "Gagal mengirim email.");
          }

          berhasil++;
        } catch (error) {
          gagal++;
          gagalDetail.push(`${item.nama} (${item.emailWali}): ${error.message}`);
          console.error("Gagal kirim ke", item.emailWali, error);
        }

        // Jeda pendek supaya pengiriman tidak terlalu bertubi-tubi.
        await new Promise(resolve => setTimeout(resolve, 800));
      }

      emailProgress.innerText = `Selesai. Berhasil: ${berhasil}, Gagal: ${gagal}`;
      btnKirimSemua.disabled = false;
      btnKirimSemua.innerText = teksAwal;

      let pesan = `Pengiriman selesai.\nBerhasil: ${berhasil}\nGagal: ${gagal}`;

      if (gagalDetail.length > 0) {
        pesan += "\n\nDetail gagal:\n" + gagalDetail.slice(0, 5).join("\n");

        if (gagalDetail.length > 5) {
          pesan += `\n...dan ${gagalDetail.length - 5} lainnya.`;
        }
      }

      alert(pesan);
    }

    async function kirimReminder(item, button) {
      if (!item) {
        alert("Data tunggakan tidak ditemukan.");
        return;
      }

      if (!item.emailWali) {
        alert("Email wali murid belum diisi pada data siswa.");
        return;
      }

      if (item.sisaTunggakan <= 0) {
        alert("Siswa ini tidak memiliki tunggakan.");
        return;
      }

      const yakin = confirm(`Kirim reminder pembayaran ke ${item.emailWali}?`);
      if (!yakin) return;

      const teksAwal = button.innerText;
      button.innerText = "Mengirim...";
      button.disabled = true;

      try {
        const response = await fetch("kirim_reminder.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/json"
          },
          body: JSON.stringify({
            nis: item.nis,
            nama: item.nama,
            emailWali: item.emailWali,
            jenisPembayaran: item.jenisPembayaran,
            totalTagihan: item.totalTagihan,
            totalBayar: item.totalBayar,
            sisaTunggakan: item.sisaTunggakan,
            status: item.status,
            kategoriAI: item.kategoriAI
          })
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
          throw new Error(result.message || "Reminder gagal dikirim.");
        }

        alert(result.message || "Reminder berhasil dikirim.");
      } catch (error) {
        console.error("Gagal mengirim reminder:", error);
        alert("Gagal mengirim reminder: " + error.message);
      } finally {
        button.innerText = teksAwal;
        button.disabled = false;
      }
    }

    searchInput.addEventListener("input", renderTable);
    filterStatus.addEventListener("change", renderTable);
    filterKategori.addEventListener("change", renderTable);
    btnKirimSemua.addEventListener("click", kirimReminderSemua);

    loadTunggakan();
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