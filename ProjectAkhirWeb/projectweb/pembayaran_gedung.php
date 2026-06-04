<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pembayaran Uang Gedung - SIKAS</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --sidebar-bg: #1e293b;
      --main-bg: #f8fafc;
      --accent: #3b82f6;
      --success: #22c55e;
      --danger: #ef4444;
      --warning: #f59e0b;
      --text-gray: #64748b;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    body { display: flex; height: 100vh; background-color: var(--main-bg); color: #1e293b; }

    /* Layout & Sidebar */
    .sidebar { width: 260px; background: var(--sidebar-bg); color: white; display: flex; flex-direction: column; padding: 20px 0; }
    .logo-area { padding: 0 25px 30px; display: flex; align-items: center; gap: 12px; font-weight: 600; font-size: 20px; }
    .logo-icon { background: var(--accent); width: 35px; height: 35px; border-radius: 8px; display: flex; align-items: center; justify-content: center; }
    .menu-section { padding: 0 15px; margin-bottom: 25px; }
    .menu-label { font-size: 11px; text-transform: uppercase; color: #94a3b8; margin-bottom: 10px; padding-left: 10px; letter-spacing: 1px; }
    .menu-item { display: flex; align-items: center; padding: 12px 15px; color: #cbd5e1; text-decoration: none; border-radius: 8px; font-size: 14px; margin-bottom: 5px; transition: 0.2s; }
    .menu-item:hover, .menu-item.active { background: rgba(255, 255, 255, 0.1); color: white; }
    .menu-item.active { border-left: 4px solid var(--accent); }

    .content { flex: 1; overflow-y: auto; display: flex; flex-direction: column; }
    .header { background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; }
    .main-padding { padding: 25px 30px; }
    
    /* UI Components */
    .total-banner { background: var(--warning); color: white; padding: 20px; border-radius: 12px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; }
    .btn-add { background: var(--accent); color: white; padding: 10px 20px; border-radius: 8px; border: none; font-weight: 600; cursor: pointer; }
    .btn-back { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 20px; padding: 8px 14px; background: #e2e8f0; color: #1e293b; text-decoration: none; font-size: 13px; border-radius: 8px; }

    /* Table & Actions */
    .table-card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
    table { width: 100%; border-collapse: collapse; }
    th { text-align: left; font-size: 11px; color: var(--text-gray); padding: 18px 20px; background: #fcfcfd; border-bottom: 1px solid #f1f5f9; }
    td { padding: 18px 20px; font-size: 14px; border-bottom: 1px solid #f1f5f9; }

    .action-group { display: flex; gap: 8px; }
    .btn-action { padding: 6px 10px; border-radius: 6px; font-size: 12px; border: 1px solid #e2e8f0; cursor: pointer; transition: 0.2s; }
    .btn-edit { background: #eff6ff; color: #2563eb; }
    .btn-delete { background: #fef2f2; color: #dc2626; }
    .btn-print { background: #f0fdf4; color: #16a34a; }

    /* Modal */
    .modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; z-index: 1000; }
    .modal-content { background: white; width: 400px; padding: 25px; border-radius: 12px; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; font-size: 13px; margin-bottom: 5px; }
    .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; }

    /* --- DESAIN STRUK BARU (FULL PAGE) --- */
    /* --- FIX 1 HALAMAN SAJA --- */
    @media print {
      body * { visibility: hidden; }
      #printContainer, #printContainer * { visibility: visible; }
      #printContainer { 
        position: absolute; 
        left: 0; 
        top: 0; 
        width: 100%;
      }
      /* Memaksa browser hanya mencetak satu halaman */
      html, body { height: 100%; overflow: hidden; }
      .struk-full { page-break-inside: avoid; break-inside: avoid; }
      
      /* Menghilangkan margin otomatis browser yang bikin kertas nambah */
      @page { margin: 0.5cm; } 
    }

    .struk-full {
      width: 100%;
      max-width: 750px;
      margin: auto;
      padding: 25px;
      box-sizing: border-box;
      border: 1px solid #eee; /* Opsional, agar ada batas saat print */
    }

    .header-struk {
      text-align: center;
      border-bottom: 2px solid #1e293b;
      padding-bottom: 20px;
      margin-bottom: 30px;
    }

    .header-struk h2 { font-size: 24px; color: #1e293b; margin-bottom: 5px; }
    .header-struk p { font-size: 13px; color: #64748b; }

    .judul-bukti {
      text-align: center;
      background: #1e293b;
      color: white;
      padding: 10px;
      margin-bottom: 30px;
      font-weight: 600;
      letter-spacing: 2px;
    }

    .info-grid {
      display: grid;
      grid-template-columns: 150px 10px auto;
      gap: 10px 0;
      margin-bottom: 30px;
      font-size: 14px;
    }

    .rincian-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 40px;
    }

    .rincian-table th {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      padding: 12px;
      text-align: left;
    }

    .rincian-table td {
      border: 1px solid #e2e8f0;
      padding: 15px;
      font-size: 15px;
    }

    .total-box {
      background: #f1f5f9;
      padding: 20px;
      text-align: center;
      border: 2px solid #e2e8f0;
      margin-bottom: 40px;
    }

    .total-box h3 { font-size: 28px; color: #1e293b; }

    .footer-struk {
      display: flex;
      justify-content: space-between;
      margin-top: 50px;
      padding: 0 40px;
    }

    .ttd-box { text-align: center; width: 200px; }
    .ttd-line { margin-top: 70px; border-top: 1px solid #1e293b; padding-top: 5px; }
  </style>
</head>
<body>

  <aside class="sidebar">
    <div class="logo-area"><div class="logo-icon">S</div><span>SIKAS</span></div>
    <div class="menu-section">
      <a href="dashboard.php" class="menu-item">🏠 Dashboard</a>
    </div>
    <div class="menu-section">
      <p class="menu-label">Transaksi</p>
      <a href="pembayaran_gedung.php" class="menu-item active">🏢 Pembayaran Gedung</a>
      <a href="tunggakan_uang_gedung.php" class="menu-item">📌 Tunggakan Gedung</a>
    </div>
  </aside>

  <main class="content">
    <header class="header">
      <div style="font-weight: 500;">Transaksi / <b>Pembayaran Uang Gedung</b></div>
      <button class="btn-add" id="openModalBtn">+ TAMBAH PEMBAYARAN</button>
    </header>

    <div class="main-padding">
     <a href="pembayaran_spp.php" class="btn-back">← Kembali ke Menu Transaksi</a>
      <div class="total-banner">
        <div><p>Total Dana Terkumpul</p><h1 id="totalAmount">Rp 0</h1></div>
        <span style="font-size: 40px;">🏢</span>
      </div>

      <div class="table-card">
        <table>
          <thead>
            <tr>
              <th>NO</th><th>SISWA</th><th>TANGGAL</th><th>JUMLAH</th><th>METODE</th><th>AKSI</th>
            </tr>
          </thead>
          <tbody id="gedungTableBody"></tbody>
        </table>
      </div>
    </div>
  </main>

  <div class="modal" id="paymentModal">
    <div class="modal-content">
      <h3 id="modalTitle" style="margin-bottom: 15px;">Tambah Pembayaran</h3>
      <input type="hidden" id="editId">
      <div class="form-group">
        <label>Pilih Siswa</label>
        <select id="inputSiswa"><option value="">-- Pilih Siswa --</option></select>
      </div>
      <div class="form-group">
        <label>Jumlah Bayar</label>
        <input type="number" id="inputJumlahBayar">
      </div>
      <div class="form-group">
        <label>Metode</label>
        <select id="inputMetode">
          <option value="TUNAI">TUNAI</option>
          <option value="TRANSFER">TRANSFER</option>
        </select>
      </div>
      <div style="display:flex; gap:10px; justify-content:flex-end;">
        <button onclick="closeModal()" style="padding:8px 15px; border:none; cursor:pointer;">Batal</button>
        <button id="saveBtn" style="padding:8px 15px; background:var(--accent); color:white; border:none; cursor:pointer; border-radius:6px;">Simpan</button>
      </div>
    </div>
  </div>

  <div id="printContainer"></div>

  <script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
    import { getFirestore, collection, addDoc, onSnapshot, deleteDoc, doc, updateDoc, getDocs, serverTimestamp, query, orderBy } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-firestore.js";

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
    const TAGIHAN_GEDUNG = 5000000;

    const tableBody = document.getElementById("gedungTableBody");
    const inputSiswa = document.getElementById("inputSiswa");

    // Load Data Siswa ke Dropdown
    const loadSiswa = async () => {
      const snap = await getDocs(collection(db, "siswa"));
      snap.forEach(d => {
        const item = d.data();
        const opt = document.createElement("option");
        opt.value = JSON.stringify({ nis: item.nis, nama: item.nama });
        opt.textContent = `${item.nis} - ${item.nama}`;
        inputSiswa.appendChild(opt);
      });
    };
    loadSiswa();

    // Listen Data Pembayaran
    onSnapshot(query(collection(db, "pembayaran_gedung"), orderBy("createdAt", "desc")), (snapshot) => {
      tableBody.innerHTML = "";
      let total = 0;
      let no = 1;

      snapshot.forEach(d => {
        const data = d.data();
        total += data.jumlahBayar;
        const row = `
          <tr>
            <td>${no++}</td>
            <td><b>${data.nama}</b><br><small>${data.nis}</small></td>
            <td>${data.tanggal}</td>
            <td>Rp ${data.jumlahBayar.toLocaleString()}</td>
            <td>${data.metode}</td>
            <td class="action-group">
              <button class="btn-action btn-print" onclick="window.printStruk('${d.id}')">🖨️ Print</button>
              <button class="btn-action btn-edit" onclick="window.prepareEdit('${d.id}', '${data.nis}', '${data.nama}', ${data.jumlahBayar}, '${data.metode}')">✏️</button>
              <button class="btn-action btn-delete" onclick="window.deleteData('${d.id}')">🗑️</button>
            </td>
          </tr>`;
        tableBody.insertAdjacentHTML("beforeend", row);
      });
      document.getElementById("totalAmount").innerText = "Rp " + total.toLocaleString();
    });

    // Fitur Print dengan Logika Status Otomatis
    window.printStruk = async (id) => {
      const snap = await getDocs(collection(db, "pembayaran_gedung"));
      let currentData = null;
      let totalTerbayarSiswa = 0;

      // Ambil data transaksi yang diklik
      snap.forEach(d => {
        if(d.id === id) currentData = d.data();
      });

      // Hitung akumulasi untuk menentukan status tunggakan
      snap.forEach(d => {
        if(d.data().nis === currentData.nis) totalTerbayarSiswa += d.data().jumlahBayar;
      });

      const sisa = TAGIHAN_GEDUNG - totalTerbayarSiswa;
      const status = sisa <= 0 ? "LUNAS" : "MENUNGGAK";

      const printContainer = document.getElementById("printContainer");
      printContainer.style.display = "block"; // Munculkan container sebelum print
      
      printContainer.innerHTML = `
        <div class="struk-full">
          <div class="header-struk">
            <h2>SIKAS</h2>
            <p>Jl. Pendidikan No. 123, Surabaya, Jawa Timur</p>
            <p>Telp: (031) 1234567 | Email: info@sikas-sekolah.sch.id</p>
          </div>

          <div class="judul-bukti">BUKTI PEMBAYARAN</div>

          <div class="info-grid">
            <div>Tanggal Bayar</div><div>:</div><div>${currentData.tanggal}</div>
            <div>NIS</div><div>:</div><div>${currentData.nis}</div>
            <div>Nama Siswa</div><div>:</div><div>${currentData.nama}</div>
            <div>Metode</div><div>:</div><div>${currentData.metode}</div>
          </div>

          <table class="rincian-table">
            <thead>
              <tr>
                <th>Deskripsi Pembayaran</th>
                <th style="text-align: right;">Jumlah</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Pembayaran Uang Gedung (Angsuran/Cicilan)</td>
                <td style="text-align: right;">Rp ${currentData.jumlahBayar.toLocaleString()}</td>
              </tr>
              <tr>
                <td>Status Tunggakan Saat Ini</td>
                <td style="text-align: right; font-weight: bold; color: ${sisa > 0 ? 'red' : 'green'};">
                   ${status} (Sisa: Rp ${sisa.toLocaleString()})
                </td>
              </tr>
            </tbody>
          </table>

          <div class="total-box">
            <p style="font-size: 12px; color: #64748b; margin-bottom: 5px;">TOTAL YANG DIBAYARKAN</p>
            <h3>Rp ${currentData.jumlahBayar.toLocaleString()}</h3>
          </div>

          <div class="footer-struk">
            <div class="ttd-box">
              <p>Yang Membayar,</p>
              <div class="ttd-line">(${currentData.nama})</div>
            </div>
            <div class="ttd-box">
              <p>Petugas Administrasi,</p>
              <div class="ttd-line">( Admin SIKAS )</div>
            </div>
          </div>
          
          <p style="text-align: center; margin-top: 50px; font-size: 11px; color: #94a3b8;">
            Bukti pembayaran ini sah dan dicetak secara otomatis oleh Sistem SIKAS.
          </p>
        </div>
      `;

      window.print();
      
      // Sembunyikan kembali setelah dialog print ditutup
      setTimeout(() => {
        printContainer.style.display = "none";
      }, 500);
    };
    // Hapus Data
    window.deleteData = async (id) => {
      if(confirm("Hapus transaksi ini?")) await deleteDoc(doc(db, "pembayaran_gedung", id));
    };

    // Prepare Edit
    window.prepareEdit = (id, nis, nama, jumlah, metode) => {
      document.getElementById("editId").value = id;
      document.getElementById("inputJumlahBayar").value = jumlah;
      document.getElementById("inputMetode").value = metode;
      document.getElementById("modalTitle").innerText = "Edit Pembayaran";
      document.getElementById("paymentModal").style.display = "flex";
      // Dropdown siswa kita buat disabled saat edit agar tidak tertukar
      document.getElementById("inputSiswa").disabled = true;
    };

    // Save/Update
    document.getElementById("saveBtn").onclick = async () => {
      const id = document.getElementById("editId").value;
      const jumlah = Number(document.getElementById("inputJumlahBayar").value);
      const metode = document.getElementById("inputMetode").value;

      try {
        if(id) {
          // Update
          await updateDoc(doc(db, "pembayaran_gedung", id), {
            jumlahBayar: jumlah, metode: metode
          });
        } else {
          // Create New
          const s = JSON.parse(document.getElementById("inputSiswa").value);
          await addDoc(collection(db, "pembayaran_gedung"), {
            nis: s.nis, nama: s.nama, jumlahBayar: jumlah, metode: metode,
            tanggal: new Date().toLocaleDateString("id-ID"),
            createdAt: serverTimestamp()
          });
        }
        closeModal();
      } catch (e) { alert("Gagal menyimpan data"); }
    };

    window.closeModal = () => {
      document.getElementById("paymentModal").style.display = "none";
      document.getElementById("editId").value = "";
      document.getElementById("inputSiswa").disabled = false;
    };

    document.getElementById("openModalBtn").onclick = () => {
      document.getElementById("modalTitle").innerText = "Tambah Pembayaran";
      document.getElementById("paymentModal").style.display = "flex";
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