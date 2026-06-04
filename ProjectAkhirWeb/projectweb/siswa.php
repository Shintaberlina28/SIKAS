<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Siswa - SIKAS</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght=300;400;500;600&display=swap" rel="stylesheet">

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
    }

    .menu-item.active {
      background: rgba(255, 255, 255, 0.1);
      color: white;
      border-left: 4px solid var(--accent);
    }

    /* --- CONTENT --- */
    .content {
      flex: 1;
      overflow-y: auto;
      min-width: 0;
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

    .section-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      gap: 15px;
    }

    .btn-add {
      background: var(--accent);
      color: white;
      padding: 10px 20px;
      border-radius: 8px;
      border: none;
      font-size: 14px;
      font-weight: 500;
      cursor: pointer;
      white-space: nowrap;
    }

    .table-container {
      background: white;
      border-radius: 12px;
      padding: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.02);
      overflow-x: auto;
    }

    table {
      width: 100%;
      min-width: 950px;
      border-collapse: collapse;
    }

    th {
      text-align: left;
      font-size: 12px;
      color: var(--text-gray);
      padding: 15px;
      border-bottom: 2px solid #f1f5f9;
      white-space: nowrap;
    }

    td {
      padding: 15px;
      font-size: 13px;
      border-bottom: 1px solid #f1f5f9;
      vertical-align: middle;
    }

    .email-cell {
      max-width: 230px;
      word-break: break-word;
    }

    .badge-aktif {
      background: #dcfce7;
      color: #166534;
      padding: 4px 12px;
      border-radius: 6px;
      font-size: 11px;
      font-weight: 600;
      display: inline-block;
      white-space: nowrap;
    }

    .action-cell {
      white-space: nowrap;
    }

    .btn-edit {
      background: #eff6ff;
      color: #1d4ed8;
      border: 1px solid #bfdbfe;
      padding: 6px 12px;
      border-radius: 6px;
      cursor: pointer;
      margin-right: 5px;
      font-size: 12px;
    }

    .btn-hapus {
      background: #fef2f2;
      color: #b91c1c;
      border: 1px solid #fecaca;
      padding: 6px 12px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 12px;
    }

    /* --- MODAL --- */
    .modal {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.5);
      align-items: center;
      justify-content: center;
      z-index: 1000;
      padding: 20px;
    }

    .modal-content {
      background: white;
      padding: 30px;
      border-radius: 12px;
      width: 450px;
      max-width: 100%;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .modal-header {
      margin-bottom: 20px;
      font-weight: 600;
      font-size: 18px;
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      font-size: 12px;
      margin-bottom: 5px;
      color: #64748b;
    }

    .form-group input {
      width: 100%;
      padding: 10px;
      border: 1px solid #e2e8f0;
      border-radius: 6px;
      outline: none;
    }

    .form-group input:focus {
      border-color: var(--accent);
    }

    .modal-footer {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-top: 20px;
    }

    .btn-cancel {
      background: #f1f5f9;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      cursor: pointer;
    }

    .btn-save {
      background: var(--accent);
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      cursor: pointer;
    }

    .btn-save:disabled {
      opacity: 0.7;
      cursor: not-allowed;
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
      background: #cbd5f5;
      transform: translateX(-2px);
    }

    /* --- FILTER STYLING --- */
    .filter-container {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .select-filter {
      padding: 8px 12px;
      font-size: 13px;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      outline: none;
      background-color: white;
      cursor: pointer;
    }

    .select-filter:focus {
      border-color: var(--accent);
    }

    @media (max-width: 768px) {
      body {
        flex-direction: column;
      }

      .sidebar {
        width: 100%;
        height: auto;
      }

      .main-padding {
        padding: 20px;
      }

      .section-header {
        flex-direction: column;
        align-items: flex-start;
      }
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
      <a href="dashboard.php" class="menu-item">🏠 Dashboard</a>
    </div>

    <div class="menu-section">
      <p class="menu-label">Master Data</p>
      <a href="coa.php" class="menu-item">📋 Chart of Account</a>
      <a href="siswa.php" class="menu-item active">👥 Data Siswa</a>
      <a href="jenis_pembayaran.php" class="menu-item">📑 Jenis Pembayaran</a>
    </div>
  </aside>

  <main class="content">
    <header class="header">
      <div style="font-weight: 500;">Data Siswa</div>
    </header>

    <div class="main-padding">
      <a href="dashboard.php" class="btn-back">← Kembali ke menu utama</a>

      <div class="section-header">
        <div class="filter-container">
          <h2 style="font-size: 20px; margin-right: 10px;">Daftar Siswa</h2>
          
          <select id="filterTingkat" class="select-filter">
            <option value="">-- Semua Angkatan --</option>
            <option value="X">X</option>
            <option value="XI">XI</option>
            <option value="XII">XII</option>
          </select>

          <select id="filterJurusan" class="select-filter">
            <option value="">-- Semua Jurusan --</option>
            <option value="Kuliner">Kuliner</option>
            <option value="Perhotelan">Perhotelan</option>
            <option value="RPL">RPL</option>
            <option value="TKJ">TKJ</option>
            <option value="Pengelasan">Pengelasan</option>
            <option value="Pertambangan">Pertambangan</option>
            <option value="Otomotif">Otomotif</option>
          </select>
        </div>
        <button class="btn-add" id="openModalBtn">+ Tambah Siswa</button>
      </div>

      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>NIS</th>
              <th>Nama</th>
              <th>Kelas</th>
              <th>Email Wali</th>
              <th>No. Telp</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>

          <tbody id="siswaTableBody">
            <tr>
              <td colspan="7" style="text-align:center; padding: 30px; color: var(--text-gray);">
                Memuat data...
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <div class="modal" id="siswaModal">
    <div class="modal-content">
      <div class="modal-header" id="modalTitle">Tambah Data Siswa</div>

      <div class="form-group">
        <label>NIS</label>
        <input type="text" id="nis" placeholder="Contoh: 222310101">
      </div>

      <div class="form-group">
        <label>Nama Lengkap</label>
        <input type="text" id="nama" placeholder="Masukkan nama siswa">
      </div>

      <div class="form-group">
        <label>Kelas</label>
        <input type="text" id="kelas" placeholder="Contoh: XII RPL 1">
      </div>

      <div class="form-group">
        <label>Email Wali Murid</label>
        <input type="email" id="emailWali" placeholder="Contoh: wali@example.com">
      </div>

      <div class="form-group">
        <label>No. Telepon</label>
        <input type="text" id="noTelp" placeholder="Contoh: 08123456789">
      </div>

      <div class="modal-footer">
        <button id="closeModalBtn" class="btn-cancel">Batal</button>
        <button id="saveSiswaBtn" class="btn-save">Simpan Data</button>
      </div>
    </div>
  </div>

  <script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
    import {
      getFirestore,
      collection,
      getDocs,
      addDoc,
      updateDoc,
      deleteDoc,
      doc,
      getDoc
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

    const tbody = document.getElementById("siswaTableBody");
    const modal = document.getElementById("siswaModal");
    
    // AMBIL ELEMENT FILTER BARU
    const filterTingkat = document.getElementById("filterTingkat");
    const filterJurusan = document.getElementById("filterJurusan");

    let editId = null;

    function escapeHTML(value) {
      return String(value ?? "-")
        .replaceAll("&", "&amp;")
        .replaceAll("<", "&lt;")
        .replaceAll(">", "&gt;")
        .replaceAll('"', "&quot;")
        .replaceAll("'", "&#039;");
    }

    async function loadSiswa() {
      tbody.innerHTML = `
        <tr>
          <td colspan="7" style="text-align:center; padding:30px; color:var(--text-gray);">
            Memuat data...
          </td>
        </tr>
      `;

      try {
        const querySnapshot = await getDocs(collection(db, "siswa"));
        tbody.innerHTML = "";

        if (querySnapshot.empty) {
          tbody.innerHTML = `
            <tr>
              <td colspan="7" style="text-align:center; padding:30px; color:var(--text-gray);">
                Belum ada data siswa
              </td>
            </tr>
          `;
          return;
        }

        // AMBIL VALUE DARI FILTER SEKARANG
        const tingkatDipilih = filterTingkat.value;
        const jurusanDipilih = filterJurusan.value;
        let counterData = 0;

        querySnapshot.forEach((docSnap) => {
          const data = docSnap.data();
          const id = docSnap.id;
          const kelasSiswa = data.kelas ? String(data.kelas).trim() : "";

          // LOGIKA PENYARINGAN KELAS (Contoh string: "XI RPL 4")
          // Pecah kata berdasarkan spasi
          const bagianKelas = kelasSiswa.split(" ");
          const tingkatSiswa = bagianKelas[0] || ""; // Menghasilkan "XI"
          const jurusanSiswa = bagianKelas[1] || ""; // Menghasilkan "RPL"

          // Validasi kecocokan filter tingkat
          if (tingkatDipilih !== "" && tingkatSiswa !== tingkatDipilih) {
            return;
          }

          // Validasi kecocokan filter jurusan
          if (jurusanDipilih !== "" && jurusanSiswa.toUpperCase() !== jurusanDipilih.toUpperCase()) {
            return;
          }

          counterData++;

          const row = `
            <tr>
              <td>${escapeHTML(data.nis)}</td>
              <td style="font-weight: 500;">${escapeHTML(data.nama)}</td>
              <td>${escapeHTML(data.kelas)}</td>
              <td class="email-cell">${escapeHTML(data.emailWali)}</td>
              <td>${escapeHTML(data.noTelp)}</td>
              <td>
                <span class="badge-aktif">${escapeHTML(data.status || "Aktif")}</span>
              </td>
              <td class="action-cell">
                <button class="btn-edit" data-id="${id}">✏️ Edit</button>
                <button class="btn-hapus" data-id="${id}">🗑️ Hapus</button>
              </td>
            </tr>
          `;

          tbody.innerHTML += row;
        });

        // JIKA SETELAH DI-FILTER TERNYATA HASILNYA KOSONG
        if (counterData === 0) {
          tbody.innerHTML = `
            <tr>
              <td colspan="7" style="text-align:center; padding:30px; color:var(--text-gray);">
                Tidak ada data siswa yang cocok dengan filter.
              </td>
            </tr>
          `;
        }

        document.querySelectorAll(".btn-edit").forEach((btn) => {
          btn.addEventListener("click", function () {
            const id = this.getAttribute("data-id");
            prepareEdit(id);
          });
        });

        document.querySelectorAll(".btn-hapus").forEach((btn) => {
          btn.addEventListener("click", async function () {
            const id = this.getAttribute("data-id");
            await hapusSiswa(id);
          });
        });

      } catch (error) {
        console.error("Gagal memuat data:", error);
        tbody.innerHTML = `
          <tr>
            <td colspan="7" style="text-align:center; padding:30px; color:red;">
              Gagal memuat data dari Firebase
            </td>
          </tr>
        `;
      }
    }

    // TAMBAHAN EVENT LISTENER PADA KEDUA DROPDOWN FILTER
    filterTingkat.addEventListener("change", loadSiswa);
    filterJurusan.addEventListener("change", loadSiswa);

    async function prepareEdit(id) {
      editId = id;

      try {
        const docRef = doc(db, "siswa", id);
        const docSnap = await getDoc(docRef);

        if (docSnap.exists()) {
          const data = docSnap.data();

          document.getElementById("nis").value = data.nis || "";
          document.getElementById("nama").value = data.nama || "";
          document.getElementById("kelas").value = data.kelas || "";
          document.getElementById("emailWali").value = data.emailWali || "";
          document.getElementById("noTelp").value = data.noTelp || "";

          document.getElementById("modalTitle").innerText = "Edit Data Siswa";
          modal.style.display = "flex";
        }
      } catch (error) {
        console.error("Gagal mengambil data siswa:", error);
        alert("Gagal mengambil data siswa.");
      }
    }

    async function hapusSiswa(id) {
      const yakin = confirm("Yakin ingin menghapus data siswa ini?");
      if (!yakin) return;

      try {
        await deleteDoc(doc(db, "siswa", id));
        alert("Data siswa berhasil dihapus.");
        loadSiswa();
      } catch (error) {
        console.error("Gagal menghapus data:", error);
        alert("Gagal menghapus data siswa.");
      }
    }

    document.getElementById("saveSiswaBtn").onclick = async function () {
      const nis = document.getElementById("nis").value.trim();
      const nama = document.getElementById("nama").value.trim();
      const kelas = document.getElementById("kelas").value.trim();
      const emailWali = document.getElementById("emailWali").value.trim();
      const noTelp = document.getElementById("noTelp").value.trim();

      if (!nis || !nama) {
        alert("NIS dan Nama harus diisi!");
        return;
      }

      if (emailWali && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailWali)) {
        alert("Format email wali murid tidak valid!");
        return;
      }

      const btnSimpan = document.getElementById("saveSiswaBtn");
      const teksAwal = btnSimpan.innerText;

      btnSimpan.innerText = "Menyimpan...";
      btnSimpan.disabled = true;

      try {
        const dataSiswa = {
          nis: nis,
          nama: nama,
          kelas: kelas,
          emailWali: emailWali,
          noTelp: noTelp,
          status: "Aktif",
          updatedAt: new Date()
        };

        if (editId) {
          await updateDoc(doc(db, "siswa", editId), dataSiswa);
          alert("Data berhasil diperbarui!");
        } else {
          dataSiswa.createdAt = new Date();
          await addDoc(collection(db, "siswa"), dataSiswa);
          alert("Data berhasil disimpan!");
        }

        resetModal();
        loadSiswa();

      } catch (e) {
        console.error("Error simpan data:", e);
        alert("Gagal menyimpan data. Pastikan koneksi internet aktif.");
      } finally {
        btnSimpan.innerText = teksAwal;
        btnSimpan.disabled = false;
      }
    };

    function resetModal() {
      modal.style.display = "none";
      editId = null;

      document.getElementById("modalTitle").innerText = "Tambah Data Siswa";
      document.getElementById("nis").value = "";
      document.getElementById("nama").value = "";
      document.getElementById("kelas").value = "";
      document.getElementById("emailWali").value = "";
      document.getElementById("noTelp").value = "";
    }

    document.getElementById("openModalBtn").onclick = () => {
      resetModal();
      modal.style.display = "flex";
    };

    document.getElementById("closeModalBtn").onclick = () => {
      resetModal();
    };

    modal.addEventListener("click", function (e) {
      if (e.target === modal) {
        resetModal();
      }
    });

    window.addEventListener("DOMContentLoaded", loadSiswa);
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