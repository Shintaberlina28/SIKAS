<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pembayaran SPP - SIKAS</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    :root { --sidebar-bg: #1e293b; --main-bg: #f8fafc; --accent: #3b82f6; --success: #22c55e; --danger: #ef4444; }
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    body { display: flex; height: 100vh; background-color: var(--main-bg); }

    /* --- SIDEBAR --- */
    .sidebar { width: 260px; background: var(--sidebar-bg); color: white; display: flex; flex-direction: column; padding: 20px 0; }
    .menu-section { padding: 0 15px; margin-bottom: 25px; }
    .menu-item { display: flex; align-items: center; padding: 12px 15px; color: #cbd5e1; text-decoration: none; border-radius: 8px; font-size: 14px; margin-bottom: 5px; }
    .menu-item.active { background: rgba(255, 255, 255, 0.1); color: white; border-left: 4px solid var(--accent); }

    .content { flex: 1; overflow-y: auto; }
    .header { background: white; padding: 15px 30px; display: flex; justify-content: space-between; border-bottom: 1px solid #e2e8f0; align-items: center; }
    .main-padding { padding: 25px 30px; }

    /* --- UI ELEMENTS --- */
    .total-banner { background: var(--success); color: white; padding: 20px; border-radius: 12px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; }
    .btn-add { background: var(--accent); color: white; padding: 10px 20px; border-radius: 8px; border: none; font-weight: 600; font-size: 13px; cursor: pointer; }
    
    .table-card { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow: hidden; }
    table { width: 100%; border-collapse: collapse; }
    th { text-align: left; font-size: 11px; color: #64748b; padding: 15px 20px; background: #fcfcfd; border-bottom: 1px solid #f1f5f9; }
    td { padding: 15px 20px; font-size: 13px; border-bottom: 1px solid #f1f5f9; }

    .btn-print { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-weight: 600; }
    .btn-delete { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-weight: 600; }
    .method-badge { padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 600; background: #e0e7ff; color: #4338ca; }

    /* --- MODAL STYLE --- */
    .modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; z-index: 100; }
    .modal-content { background: white; padding: 30px; border-radius: 12px; width: 450px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
    .modal-header { margin-bottom: 20px; font-weight: 600; font-size: 18px; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; font-size: 12px; margin-bottom: 5px; color: #64748b; }
    .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; outline: none; }
    .modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; }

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
  </style>
</head>
<body>
  <aside class="sidebar">
    <div class="menu-section"><a href="dashboard.php" class="menu-item">🏠 Dashboard</a></div>
    <div class="menu-section">
      <p style="font-size: 11px; color: #94a3b8; margin-bottom: 10px; padding-left: 10px;">TRANSAKSI</p>
      <a href="pembayaran_spp.php" class="menu-item active">💳 Pembayaran SPP</a>
      <a href="pembayaran_gedung.php" class="menu-item">🏢 Pembayaran Gedung</a>
      <a href="pemasukan_lain.php" class="menu-item">⬆️ Pemasukan Lain</a>
      <a href="jurnal_umum.php" class="menu-item">📖 Jurnal Umum</a>
    </div>
  </aside>

  <main class="content">
    <header class="header">
      <div style="font-weight: 500;">Data Pembayaran SPP</div>
      <button class="btn-add" id="openModalBtn">+ TAMBAH PEMBAYARAN</button>
    </header>

    <div class="main-padding">
      <a href="dashboard.php" class="btn-back">← Kembali ke Dashboard</a>
      <div class="total-banner">
        <div>
          <p style="font-size: 14px; opacity: 0.9;">Total Pembayaran</p>
          <h1 id="totalAmount">Rp 0</h1>
        </div>
        <span style="font-size: 40px;">💰</span>
      </div>

      <div class="table-card">
        <table>
          <thead>
            <tr>
              <th>NO. TRANSAKSI</th>
              <th>TANGGAL</th>
              <th>SISWA</th>
              <th>JUMLAH</th>
              <th>METODE</th>
              <th>AKSI</th>
            </tr>
          </thead>
          <tbody id="sppTableBody">
            <tr><td colspan="6" style="text-align:center; padding:20px;">Memuat data...</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <div class="modal" id="pembayaranModal">
    <div class="modal-content">
      <div class="modal-header">Tambah Pembayaran</div>
      <div class="form-group">
        <label>Nama Siswa</label>
        <select id="inputSiswa">
          <option value="">-- Pilih Siswa --</option>
        </select>
      </div>
      <div class="form-group">
        <label>Jumlah Bayar (Rp)</label>
        <input type="number" id="inputJumlah" placeholder="Angka saja, misal: 500000">
      </div>
      <div class="form-group">
        <label>Metode</label>
        <select id="inputMetode">
          <option value="TUNAI">TUNAI</option>
          <option value="TRANSFER">TRANSFER</option>
        </select>
      </div>
      <div class="modal-footer">
        <button id="closeModalBtn" style="background:#f1f5f9; border:none; padding:10px 20px; border-radius:8px; cursor:pointer;">Batal</button>
        <button id="btnSimpan" style="background:var(--accent); color:white; border:none; padding:10px 20px; border-radius:8px; cursor:pointer;">Simpan</button>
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
    query,
    orderBy,
    deleteDoc,
    doc,
    getDocs,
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
  const db = getFirestore(app);

  const tableBody = document.getElementById("sppTableBody");
  const modal = document.getElementById("pembayaranModal");
  const inputSiswa = document.getElementById("inputSiswa");
  const inputJumlah = document.getElementById("inputJumlah");
  const inputMetode = document.getElementById("inputMetode");

  function formatRupiah(angka) {
    return "Rp " + Number(angka || 0).toLocaleString("id-ID");
  }

  async function loadSiswa() {
    inputSiswa.innerHTML = '<option value="">-- Pilih Siswa --</option>';

    try {
      const snapshot = await getDocs(collection(db, "siswa"));

      snapshot.forEach((docSnap) => {
        const data = docSnap.data();

        const option = document.createElement("option");
        option.value = JSON.stringify({
          nis: data.nis || "",
          nama: data.nama || ""
        });
        option.textContent = `${data.nis || "-"} - ${data.nama || "-"}`;

        inputSiswa.appendChild(option);
      });
    } catch (error) {
      console.error("Gagal memuat siswa:", error);
      alert("Data siswa gagal dimuat.");
    }
  }

  loadSiswa();

  const q = query(collection(db, "pembayaran"), orderBy("createdAt", "desc"));
  
  onSnapshot(q, (snapshot) => {
      tableBody.innerHTML = "";
      let totalSemua = 0;

      if (snapshot.empty) {
          tableBody.innerHTML = `<tr><td colspan="6" style="text-align:center; padding:20px;">Belum ada data pembayaran.</td></tr>`;
          document.getElementById("totalAmount").innerText = "Rp 0";
          return;
      }

      snapshot.forEach((docData) => {
          const data = docData.data();
          const id = docData.id;
          totalSemua += Number(data.jumlah || 0);

          const row = `
          <tr>
            <td>${data.noTrx || "-"}</td>
            <td>${data.tanggal || "-"}</td>
            <td><b>${data.nama || "-"}</b></td>
            <td style="color: #059669; font-weight: 600;">${formatRupiah(data.jumlah)}</td>
            <td><span class="method-badge">${data.metode || "-"}</span></td>
            <td>
              <button class="btn-print" onclick="window.open('cetak_struk.php?id=${id}', '_blank')">🖨️ Print</button>
              <button class="btn-delete" onclick="hapusData('${id}')">🗑️ Hapus</button>
            </td>
          </tr>
        `;
          tableBody.insertAdjacentHTML("beforeend", row);
      });

      document.getElementById("totalAmount").innerText = formatRupiah(totalSemua);
  });

  window.hapusData = async function(id) {
      if (confirm("Hapus data pembayaran ini secara permanen dari database?")) {
          try {
              await deleteDoc(doc(db, "pembayaran", id));
              alert("Data berhasil dihapus!");
          } catch (error) {
              alert("Gagal menghapus data: " + error.message);
          }
      }
  };

  document.getElementById("btnSimpan").onclick = async () => {
    const siswaValue = inputSiswa.value;
    const jumlah = Number(inputJumlah.value);
    const metode = inputMetode.value;

    if (!siswaValue) {
      alert("Pilih siswa dulu!");
      return;
    }

    if (!jumlah || jumlah <= 0) {
      alert("Jumlah bayar harus diisi!");
      return;
    }

    const siswa = JSON.parse(siswaValue);
    const noTrx = "SPP-" + Date.now();
    const tanggalDisplay = new Date().toLocaleDateString("id-ID");
    const tanggalISO = new Date().toISOString().split("T")[0];

    try {
      await addDoc(collection(db, "pembayaran"), {
        noTrx: noTrx,
        tanggal: tanggalDisplay,
        tanggalISO: tanggalISO,
        nis: siswa.nis,
        nama: siswa.nama,
        jenisPembayaran: "SPP",
        jumlah: jumlah,
        metode: metode,
        createdAt: serverTimestamp()
      });

      await addDoc(collection(db, "jurnal_umum"), {
        tanggal: tanggalDisplay,
        tanggalISO: tanggalISO,
        keterangan: "Pembayaran SPP - " + siswa.nama,
        jenis: "Umum",
        ref: "Auto",
        akunDebit: "Kas",
        kodeDebit: "1-101",
        akunKredit: "Pendapatan SPP",
        kodeKredit: "4-101",
        debit: jumlah,
        kredit: jumlah,
        createdAt: serverTimestamp()
      });

      alert("Pembayaran SPP berhasil disimpan!");
      modal.style.display = "none";
      inputSiswa.value = "";
      inputJumlah.value = "";
      inputMetode.value = "TUNAI";
    } catch (e) {
      console.error("Gagal menyimpan pembayaran SPP:", e);
      alert("Gagal menyimpan ke Firebase!");
    }
  };

  document.getElementById("openModalBtn").onclick = () => {
    modal.style.display = "flex";
  };

  document.getElementById("closeModalBtn").onclick = () => {
    modal.style.display = "none";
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

<script>
(function() {
    const urlParams = new URLSearchParams(window.location.search);
    const roleUser = urlParams.get('role');

    if (roleUser === 'bendahara') {
        // 1. Sesuaikan tombol kembali ke dashboard utama agar role tidak hilang
        const btnBack = document.querySelector('.btn-back');
        if (btnBack) {
            btnBack.setAttribute('href', 'dashboard.php?role=bendahara');
            btnBack.innerHTML = '← Kembali ke Dashboard Bendahara';
        }

        // 2. Batasi navigasi sidebar agar hanya menampilkan menu yang diizinkan untuk bendahara
        const menuItems = document.querySelectorAll('.sidebar .menu-item');
        
        // Daftar file halaman yang boleh diakses oleh bendahara
        const allowedPages = [
            'dashboard.php',
            'laporan_keuangan.php',
            'tunggakan_uang_gedung.php',
            'pembayaran_spp.php',
            'pembayaran_gedung.php'
        ];

        menuItems.forEach((item) => {
            const href = item.getAttribute('href');
            
            // Periksa apakah menu ini ada di daftar allowedPages
            const isAllowed = allowedPages.some(page => href && href.includes(page));

            if (isAllowed) {
                // Tambahkan parameter ?role=bendahara ke link secara otomatis jika belum ada
                if (href && !href.includes('role=bendahara')) {
                    const separator = href.includes('?') ? '&' : '?';
                    item.setAttribute('href', href + separator + 'role=bendahara');
                }
            } else {
                // Sembunyikan menu yang tidak boleh diakses oleh bendahara
                item.style.display = 'none';
            }
        });
        
        // 3. Tambahkan teks tanda akses pada Header Title
        const headerTitle = document.querySelector('.header div');
        if (headerTitle) {
            headerTitle.innerHTML += ' <span style="font-size: 12px; color: #3b82f6; font-weight: 400; margin-left: 10px;">(Akses: Bendahara)</span>';
        }
    }
})();
</script>
</body>
</html>