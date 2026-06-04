<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cetak Laporan Kas - SIKAS</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      color: #000000;
      background: #ffffff;
      padding: 20px;
      margin: 0;
    }

    /* HEADER KOP SIKAS FORMAL */
    .header-kop {
      text-align: center;
      border-bottom: 2px solid #000000;
      padding-bottom: 12px;
      margin-bottom: 20px;
    }
    .header-kop h1 {
      font-size: 22px;
      margin: 0 0 4px 0;
      font-weight: bold;
      letter-spacing: 1px;
    }
    .header-kop p {
      font-size: 11px;
      margin: 2px 0;
      color: #333333;
    }

    /* LABEL DOKUMEN BLACK BAR */
    .title-bar {
      background: #000000;
      color: #ffffff;
      text-align: center;
      padding: 8px 0;
      font-size: 14px;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-bottom: 10px;
    }
    .periode-text {
      text-align: center;
      font-size: 12px;
      margin-bottom: 25px;
      font-weight: 500;
    }

    /* SECTION GRUP KATEGORI */
    .section-title {
      background: #000000;
      color: #ffffff;
      font-size: 11px;
      font-weight: bold;
      padding: 6px 10px;
      text-transform: uppercase;
      margin-top: 20px;
      margin-bottom: 0;
    }

    /* TABEL DATA */
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 15px;
    }
    th {
      background: #000000;
      color: #ffffff;
      font-size: 11px;
      font-weight: bold;
      padding: 6px 10px;
      border: 1px solid #000000;
      text-align: left;
    }
    td {
      padding: 8px 10px;
      font-size: 11px;
      border: 1px solid #cccccc;
    }
    
    /* WIDTH COLS */
    .col-no { width: 5%; text-align: center; }
    .col-tgl { width: 15%; }
    .col-ket { width: 35%; }
    .col-deb { width: 15%; }
    .col-kre { width: 15%; }
    .col-total { width: 15%; text-align: right; }

    .text-right { text-align: right; }
    
    /* SUB TOTAL ROW */
    .row-subtotal {
      background: #eaeded;
      font-weight: bold;
    }

    /* RINGKASAN AKHIR */
    .grand-summary {
      margin-top: 25px;
      border-top: 2px solid #000000;
      padding-top: 10px;
    }
    .summary-line {
      display: flex;
      justify-content: flex-end;
      font-size: 12px;
      font-weight: bold;
      margin-bottom: 5px;
    }
    .summary-line span {
      width: 180px;
      text-align: right;
    }

    /* BLOCK TANDA TANGAN */
    .signature-container {
      display: flex;
      justify-content: space-between;
      margin-top: 50px;
      page-break-inside: avoid;
    }
    .sig-box {
      text-align: center;
      width: 220px;
      font-size: 12px;
    }
    .sig-space {
      height: 65px;
    }
    .sig-line {
      border-bottom: 1px solid #000000;
      padding-bottom: 3px;
      font-weight: bold;
    }

    @media print {
      body { padding: 0; }
      @page { margin: 1cm; }
    }
  </style>
</head>
<body>

  <div class="header-kop">
    <h1>SIKAS</h1>
    <p>SISTEM INFORMASI KEUANGAN SEKOLAH</p>
    <p>Jl. Pendidikan No. 123, Surabaya, Jawa Timur | Telp: (031) 1234567</p>
  </div>

  <div class="title-bar">LAPORAN KAS</div>
  <div class="periode-text" id="textPeriode">Periode: Semua Data</div>

  <div id="containerLaporan">
    <p style="text-align: center; font-size: 12px; color: #64748b;">Memetakan struktur laporan kas...</p>
  </div>

  <div class="grand-summary">
    <div class="summary-line">SALDO AWAL KAS : <span id="grandAwal">Rp 0</span></div>
    <div class="summary-line">TOTAL MASUK : <span id="grandMasuk" style="color: green;">Rp 0</span></div>
    <div class="summary-line">TOTAL KELUAR : <span id="grandKeluar" style="color: red;">Rp 0</span></div>
    <div class="summary-line" style="font-size: 14px;">SALDO AKHIR KAS : <span id="grandAkhir" style="border-bottom: 3px double #000000;">Rp 0</span></div>
  </div>

  <div class="signature-container">
    <div class="sig-box">
      <p>&nbsp;</p>
      <p>Yang Membayar,</p>
      <div class="sig-space"></div>
      <p class="sig-line">( .................................... )</p>
    </div>
    <div class="sig-box">
      <p id="dateTempat">Surabaya, -</p>
      <p>Petugas Administrasi,</p>
      <div class="sig-space"></div>
      <p class="sig-line">( Admin SIKAS )</p>
    </div>
  </div>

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

    function rupiah(x) {
      return "Rp " + Number(x || 0).toLocaleString("id-ID");
    }

    // Ambil Parameter Tanggal dari URL query string
    const urlParams = new URLSearchParams(window.location.search);
    const tglAwal = urlParams.get('tglAwal') || "";
    const tglAkhir = urlParams.get('tglAkhir') || "";

    // Set Text Informasi Periode Atas
    if(tglAwal || tglAkhir) {
      const pAwal = tglAwal ? tglAwal.split('-').reverse().join('/') : "...";
      const pAkhir = tglAkhir ? tglAkhir.split('-').reverse().join('/') : "...";
      document.getElementById("textPeriode").innerText = `Periode: ${pAwal} s/d ${pAkhir}`;
    }

    // Tanggal Cetak Nota kanan bawah
    const hariIni = new Date();
    const opsi = { year: 'numeric', month: 'long', day: 'numeric' };
    document.getElementById("dateTempat").innerText = "Surabaya, " + hariIni.toLocaleDateString('id-ID', opsi);

    // Template struktur pembuatan tabel per grup kategori
    function buatTemplateTabel(judulGrup, listData, isPendapatan) {
      if(listData.length === 0) return "";

      let html = `<div class="section-title">${judulGrup}</div>`;
      html += `
        <table>
          <thead>
            <tr>
              <th class="col-no">No</th>
              <th class="col-tgl">Tanggal</th>
              <th class="col-ket">Keterangan / Deskripsi</th>
              <th class="col-deb">Akun Debit</th>
              <th class="col-kre">Akun Kredit</th>
              <th class="col-total">Jumlah (Rp)</th>
            </tr>
          </thead>
          <tbody>
      `;

      let subtotal = 0;
      listData.forEach((item, index) => {
        const nominal = isPendapatan ? Number(item.kredit || 0) : Number(item.debit || 0);
        subtotal += nominal;

        html += `
          <tr>
            <td class="col-no">${index + 1}</td>
            <td>${item.tanggal || "-"}</td>
            <td>${item.keterangan || "-"}</td>
            <td>${item.akunDebit || "-"}</td>
            <td>${item.akunKredit || "-"}</td>
            <td class="text-right">${rupiah(nominal)}</td>
          </tr>
        `;
      });

      html += `
          <tr class="row-subtotal">
            <td colspan="5" class="text-right">Subtotal ${judulGrup}:</td>
            <td class="text-right">${rupiah(subtotal)}</td>
          </tr>
        </tbody>
        </table>
      `;

      return { html: html, subtotal: subtotal };
    }

    async function generateLaporan() {
      try {
        const snapshot = await getDocs(collection(db, "jurnal_umum"));
        let semuaJurnal = [];

        snapshot.forEach((docSnap) => {
          semuaJurnal.push(docSnap.data());
        });

        // Filter tanggal sesuai input dari halaman induk
        const dataTerfilter = semuaJurnal.filter((item) => {
          const tgl = item.tanggalISO || "";
          let cocok = true;
          if (tglAwal) cocok = tgl >= tglAwal;
          if (cocok && tglAkhir) cocok = tgl <= tglAkhir;
          return cocok;
        });

        // Pengelompokan Array Data Laporan Berdasarkan Nama Akun
        const grupSPP = [];
        const grupGedung = [];
        const grupLain = [];
        const grupBeban = [];

        let totalMasuk = 0;
        let totalKeluar = 0;

        dataTerfilter.forEach((item) => {
          const akunDebit = (item.akunDebit || "").toLowerCase();
          const akunKredit = (item.akunKredit || "").toLowerCase();

          if (akunKredit.includes("pendapatan")) {
            totalMasuk += Number(item.kredit || 0);
            if (akunKredit.includes("spp")) {
              grupSPP.push(item);
            } else if (akunKredit.includes("gedung")) {
              grupGedung.push(item);
            } else {
              grupLain.push(item);
            }
          }

          if (akunDebit.includes("beban")) {
            totalKeluar += Number(item.debit || 0);
            grupBeban.push(item);
          }
        });

        // Pembuatan View HTML Komponen Tabel secara dinamis
        let htmlFinal = "";
        
        const resSPP = buatTemplateTabel("Pemasukan dari Pembayaran SPP", grupSPP, true);
        const resGedung = buatTemplateTabel("Pemasukan Pembayaran Gedung", grupGedung, true);
        const resLain = buatTemplateTabel("Pemasukan Lain-lain", grupLain, true);
        const resBeban = buatTemplateTabel("Pengeluaran / Beban Operasional", grupBeban, false);

        htmlFinal += resSPP.html || "";
        htmlFinal += resGedung.html || "";
        htmlFinal += resLain.html || "";
        htmlFinal += resBeban.html || "";

        if(htmlFinal === "") {
          htmlFinal = `<p style="text-align: center; font-size: 13px; padding: 40px; color:#64748b;">Tidak ada sirkulasi kas pada periode ini.</p>`;
        }

        document.getElementById("containerLaporan").innerHTML = htmlFinal;

        // Tulis Angka Grand Total Paling Bawah
        document.getElementById("grandMasuk").innerText = rupiah(totalMasuk);
        document.getElementById("grandKeluar").innerText = rupiah(totalKeluar);
        document.getElementById("grandAkhir").innerText = rupiah(totalMasuk - totalKeluar);

        // Triger cetak print otomatis
        setTimeout(() => {
          window.print();
        }, 1000);

      } catch (error) {
        console.error("Gagal mencetak berkas laporan SIKAS:", error);
        document.getElementById("containerLaporan").innerHTML = `<p style="color:red; text-align:center;">Gagal memuat database laporan.</p>`;
      }
    }

    generateLaporan();
  </script>
</body>
</html>