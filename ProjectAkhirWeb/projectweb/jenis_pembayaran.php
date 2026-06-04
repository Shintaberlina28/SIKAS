<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jenis Pembayaran - SIKAS</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --sidebar-bg: #1e293b;
      --main-bg: #f8fafc;
      --accent: #3b82f6;
      --text-gray: #64748b;
      --danger: #ef4444;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    body { display: flex; height: 100vh; background-color: var(--main-bg); color: #1e293b; }

    .sidebar { width: 260px; background: var(--sidebar-bg); color: white; display: flex; flex-direction: column; padding: 20px 0; }
    .logo-area { padding: 0 25px 30px; display: flex; align-items: center; gap: 12px; font-weight: 600; font-size: 20px; }
    .logo-icon { background: var(--accent); width: 35px; height: 35px; border-radius: 8px; display: flex; align-items: center; justify-content: center; }
    .menu-section { padding: 0 15px; margin-bottom: 25px; }
    .menu-label { font-size: 11px; text-transform: uppercase; color: #94a3b8; margin-bottom: 10px; padding-left: 10px; letter-spacing: 1px; }
    .menu-item { display: flex; align-items: center; padding: 12px 15px; color: #cbd5e1; text-decoration: none; border-radius: 8px; font-size: 14px; transition: 0.3s; margin-bottom: 5px; }
    .menu-item:hover, .menu-item.active { background: rgba(255, 255, 255, 0.1); color: white; }
    .menu-item.active { border-left: 4px solid var(--accent); }

    .content { flex: 1; overflow-y: auto; display: flex; flex-direction: column; }
    .header { background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; }
    .main-padding { padding: 25px 30px; }

    .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
    .btn-add { background: var(--accent); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.3); border: none; cursor: pointer; }

    .table-card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
    table { width: 100%; border-collapse: collapse; }
    th { text-align: left; font-size: 11px; text-transform: uppercase; color: var(--text-gray); padding: 18px 20px; background: #fcfcfd; border-bottom: 1px solid #f1f5f9; letter-spacing: 0.5px; }
    td { padding: 18px 20px; font-size: 14px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }

    .btn-group { display: flex; gap: 8px; justify-content: flex-end; }
    .btn-edit { background: #fffbeb; color: #b45309; padding: 6px 14px; border-radius: 6px; border: 1px solid #fde68a; cursor: pointer; font-size: 12px; font-weight: 600; }
    .btn-delete { background: #fef2f2; color: #b91c1c; padding: 6px 14px; border-radius: 6px; border: 1px solid #fecaca; cursor: pointer; font-size: 12px; font-weight: 600; }

    .nominal-text { color: #059669; font-weight: 600; }
    .avatar { width: 32px; height: 32px; background: var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 12px; font-weight: bold; }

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

    .modal {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.45);
      align-items: center;
      justify-content: center;
      z-index: 999;
    }

    .modal-content {
      width: 420px;
      background: white;
      border-radius: 12px;
      padding: 24px;
      box-shadow: 0 12px 30px rgba(0,0,0,0.15);
    }

    .modal-title {
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 18px;
    }

    .form-group { margin-bottom: 15px; }
    .form-group label {
      display: block;
      font-size: 13px;
      color: #475569;
      margin-bottom: 6px;
    }

    .form-group input {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      outline: none;
      font-size: 14px;
    }

    .modal-actions {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-top: 20px;
    }

    .btn-cancel {
      background: #e2e8f0;
      color: #1e293b;
      border: none;
      padding: 10px 16px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 500;
    }

    .btn-save {
      background: var(--accent);
      color: white;
      border: none;
      padding: 10px 16px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
    }

    .empty-row {
      text-align: center;
      color: #64748b;
      padding: 22px;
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
      <a href="siswa.php" class="menu-item">👥 Data Siswa</a>
      <a href="jenis_pembayaran.php" class="menu-item active">📑 Jenis Pembayaran</a>
    </div>
  </aside>

  <main class="content">
    <header class="header">
      <div style="font-weight: 500; color: #475569;">Master Data / <span style="color: #1e293b; font-weight: 600;">Jenis Pembayaran</span></div>
      <div style="display: flex; gap: 15px; align-items: center;">
        <span style="cursor: pointer;">🔔</span>
        <div style="display: flex; align-items: center; gap: 10px; cursor: pointer; padding: 5px 10px; border-radius: 8px;">
          <div class="avatar">A</div>
          <span style="font-size: 14px; font-weight: 500;">Admin ▾</span>
        </div>
      </div>
    </header>

    <div class="main-padding">
      <a href="dashboard.php" class="btn-back">← Kembali ke menu utama</a>

      <div class="section-header">
        <h2 style="font-size: 20px; font-weight: 600;">Daftar Jenis Pembayaran</h2>
        <button class="btn-add" id="openModalBtn">+ TAMBAH JENIS PEMBAYARAN</button>
      </div>

      <div class="table-card">
        <table>
          <thead>
            <tr>
              <th style="width: 60px;">NO</th>
              <th>NAMA JENIS PEMBAYARAN</th>
              <th>NOMINAL</th>
              <th style="text-align: right; padding-right: 40px;">AKSI</th>
            </tr>
          </thead>
          <tbody id="paymentTableBody">
            <tr>
              <td colspan="4" class="empty-row">Memuat data...</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <div class="modal" id="paymentModal">
    <div class="modal-content">
      <div class="modal-title" id="modalTitle">Tambah Jenis Pembayaran</div>

      <div class="form-group">
        <label for="namaPembayaran">Nama Jenis Pembayaran</label>
        <input type="text" id="namaPembayaran" placeholder="Contoh: Uang Gedung">
      </div>

      <div class="form-group">
        <label for="nominalPembayaran">Nominal</label>
        <input type="number" id="nominalPembayaran" placeholder="Contoh: 3000000">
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
      updateDoc,
      getDoc,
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

    const paymentTableBody = document.getElementById("paymentTableBody");
    const paymentModal = document.getElementById("paymentModal");
    const modalTitle = document.getElementById("modalTitle");
    const namaPembayaran = document.getElementById("namaPembayaran");
    const nominalPembayaran = document.getElementById("nominalPembayaran");
    const saveBtn = document.getElementById("saveBtn");

    let editId = null;

    function formatRupiah(angka) {
      return "Rp " + Number(angka || 0).toLocaleString("id-ID");
    }

    function resetForm() {
      editId = null;
      modalTitle.textContent = "Tambah Jenis Pembayaran";
      namaPembayaran.value = "";
      nominalPembayaran.value = "";
    }

    function openModal() {
      paymentModal.style.display = "flex";
    }

    function closeModal() {
      paymentModal.style.display = "none";
      resetForm();
    }

    document.getElementById("openModalBtn").addEventListener("click", () => {
      resetForm();
      openModal();
    });

    document.getElementById("closeModalBtn").addEventListener("click", closeModal);

    window.addEventListener("click", (e) => {
      if (e.target === paymentModal) closeModal();
    });

    const q = query(collection(db, "jenis_pembayaran"), orderBy("createdAt", "desc"));
    onSnapshot(q, (snapshot) => {
      paymentTableBody.innerHTML = "";

      if (snapshot.empty) {
        paymentTableBody.innerHTML = `<tr><td colspan="4" class="empty-row">Belum ada data jenis pembayaran.</td></tr>`;
        return;
      }

      let no = 1;
      snapshot.forEach((item) => {
        const data = item.data();
        const row = `
          <tr>
            <td>${no++}</td>
            <td style="font-weight: 500;">${data.nama || "-"}</td>
            <td><span class="nominal-text">${formatRupiah(data.nominal)}</span></td>
            <td>
              <div class="btn-group">
                <button class="btn-edit" data-id="${item.id}">📝 Edit</button>
                <button class="btn-delete" data-id="${item.id}">🗑️ Hapus</button>
              </div>
            </td>
          </tr>
        `;
        paymentTableBody.insertAdjacentHTML("beforeend", row);
      });

      document.querySelectorAll(".btn-edit").forEach((btn) => {
        btn.addEventListener("click", async () => {
          const id = btn.getAttribute("data-id");
          await editData(id);
        });
      });

      document.querySelectorAll(".btn-delete").forEach((btn) => {
        btn.addEventListener("click", async () => {
          const id = btn.getAttribute("data-id");
          await hapusData(id);
        });
      });
    });

    saveBtn.addEventListener("click", async () => {
      const nama = namaPembayaran.value.trim();
      const nominal = Number(nominalPembayaran.value);

      if (!nama || !nominal) {
        alert("Nama dan nominal wajib diisi.");
        return;
      }

      try {
        if (editId) {
          await updateDoc(doc(db, "jenis_pembayaran", editId), {
            nama,
            nominal,
            updatedAt: serverTimestamp()
          });
          alert("Data berhasil diperbarui.");
        } else {
          await addDoc(collection(db, "jenis_pembayaran"), {
            nama,
            nominal,
            createdAt: serverTimestamp()
          });
          alert("Data berhasil ditambahkan.");
        }

        closeModal();
      } catch (error) {
        console.error("Gagal menyimpan data:", error);
        alert("Gagal menyimpan data ke Firebase.");
      }
    });

    async function editData(id) {
      try {
        const ref = doc(db, "jenis_pembayaran", id);
        const snap = await getDoc(ref);

        if (!snap.exists()) {
          alert("Data tidak ditemukan.");
          return;
        }

        const data = snap.data();
        editId = id;
        modalTitle.textContent = "Edit Jenis Pembayaran";
        namaPembayaran.value = data.nama || "";
        nominalPembayaran.value = data.nominal || "";
        openModal();
      } catch (error) {
        console.error("Gagal mengambil data:", error);
        alert("Gagal membuka data untuk edit.");
      }
    }

    async function hapusData(id) {
      const yakin = confirm("Apakah Anda yakin ingin menghapus data ini?");
      if (!yakin) return;

      try {
        await deleteDoc(doc(db, "jenis_pembayaran", id));
        alert("Data berhasil dihapus.");
      } catch (error) {
        console.error("Gagal menghapus data:", error);
        alert("Gagal menghapus data.");
      }
    }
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