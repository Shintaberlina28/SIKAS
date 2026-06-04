<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Cetak Bukti Pembayaran</title>
  <style>
    body { font-family: 'Courier New', Courier, monospace; background: #f0f0f0; padding: 20px; }
    .struk-container { background: white; width: 800px; margin: 0 auto; padding: 40px; border: 1px solid #ddd; position: relative; }
    .header-struk { text-align: center; margin-bottom: 30px; border-bottom: 2px double #000; padding-bottom: 15px; }
    .header-struk h1 { margin: 0; font-size: 24px; letter-spacing: 2px; }
    .header-struk p { margin: 5px 0; font-size: 12px; }
    .title-box { background: #000; color: white; text-align: center; padding: 8px; font-weight: bold; margin-bottom: 20px; }
    .info-grid { display: grid; grid-template-columns: 180px 10px auto; gap: 10px; margin-bottom: 8px; font-size: 14px; }
    .divider { border-top: 1px solid #000; margin: 15px 0; }
    .amount-box { border: 2px solid #000; padding: 20px; text-align: center; margin-top: 30px; }
    .amount-box h2 { margin: 0; font-size: 28px; }
    .terbilang { font-style: italic; font-size: 13px; margin-top: 5px; color: #555; text-transform: capitalize; }
    .footer-grid { display: flex; justify-content: space-between; margin-top: 50px; text-align: center; }
    .signature-space { height: 80px; }
    .no-print-btn { position: fixed; top: 20px; right: 20px; background: #3b82f6; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
    @media print { .no-print { display: none; } body { background: white; padding: 0; } .struk-container { border: none; width: 100%; } }
  </style>
</head>
<body>

  <button class="no-print-btn no-print" onclick="window.print()">Cetak Struk</button>

  <div class="struk-container" id="printableArea">
    <div class="header-struk">
      <h1>SIKAS</h1>
      <p>SISTEM INFORMASI KEUANGAN SEKOLAH</p>
      <p>Jl. Pendidikan No. 123, Surabaya, Jawa Timur</p>
      <p>Telp: (031) 1234567 | Email: info@sikas-sekolah.sch.id</p>
    </div>

    <div class="title-box">BUKTI PEMBAYARAN</div>

    <div class="info-grid"><span>No. Transaksi</span><span>:</span><b id="noTrx">...</b></div>
    <div class="info-grid"><span>Tanggal Bayar</span><span>:</span><span id="tglBayar">...</span></div>
    <div class="info-grid"><span>Waktu</span><span>:</span><span id="waktuBayar">...</span></div>
    
    <div class="divider"></div>

    <div class="info-grid"><span>NIS</span><span>:</span><span id="nis">...</span></div>
    <div class="info-grid"><span>Nama Siswa</span><span>:</span><span id="namaSiswa">...</span></div>
    <div class="info-grid"><span>Kelas</span><span>:</span><span id="kelas">... (SMK RPL)</span></div>

    <div class="divider"></div>

    <div class="info-grid"><span>Jenis Pembayaran</span><span>:</span><span id="jenis">...</span></div>
    <div class="info-grid"><span>Metode Pembayaran</span><span>:</span><span id="metode">...</span></div>
    <div class="info-grid"><span>Keterangan</span><span>:</span><span id="keterangan">...</span></div>

    <div class="amount-box">
        <p style="font-size: 12px; margin-bottom: 5px;">JUMLAH YANG DIBAYARKAN</p>
        <h2 id="totalBayar">Rp 0</h2>
        <p class="terbilang" id="terbilangText"># ... #</p>
    </div>

    <div class="footer-grid">
      <div style="width: 200px;">
        <p>Yang Membayar,</p>
        <div class="signature-space"></div>
        <p>( <span id="namaSiswaFooter">................</span> )</p>
      </div>
      <div style="width: 200px;">
        <p>Petugas,</p>
        <div class="signature-space"></div>
        <p>( Admin )</p>
      </div>
    </div>

    <center style="margin-top: 40px; font-size: 10px; color: #888;">
      Bukti pembayaran ini sah dan diproses oleh sistem<br>
      Dicetak pada: <span id="currentDate"></span><br>
      *** TERIMA KASIH ATAS PEMBAYARAN ANDA ***
    </center>
  </div>

<script type="module">
  import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
  import { getFirestore, doc, getDoc } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-firestore.js";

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

  // Fungsi Terbilang Otomatis
  function terbilang(angka) {
    const bilne = ["", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas"];
    if (angka < 12) return bilne[angka];
    else if (angka < 20) return terbilang(angka - 10) + " Belas";
    else if (angka < 100) return terbilang(Math.floor(angka / 10)) + " Puluh " + terbilang(angka % 10);
    else if (angka < 200) return " Seratus " + terbilang(angka - 100);
    else if (angka < 1000) return terbilang(Math.floor(angka / 100)) + " Ratus " + terbilang(angka % 100);
    else if (angka < 2000) return " Seribu " + terbilang(angka - 1000);
    else if (angka < 1000000) return terbilang(Math.floor(angka / 1000)) + " Ribu " + terbilang(angka % 1000);
    else if (angka < 1000000000) return terbilang(Math.floor(angka / 1000000)) + " Juta " + terbilang(angka % 1000000);
    return "";
  }

  // Ambil data dari URL
  const urlParams = new URLSearchParams(window.location.search);
  const docId = urlParams.get('id');

  if (docId) {
    const docRef = doc(db, "pembayaran", docId);
    const docSnap = await getDoc(docRef);

    if (docSnap.exists()) {
      const data = docSnap.data();
      const formatRupiah = (a) => "Rp " + Number(a).toLocaleString("id-ID");

      // Isi Data Otomatis
      document.getElementById('noTrx').innerText = data.noTrx;
      document.getElementById('tglBayar').innerText = data.tanggal;
      document.getElementById('nis').innerText = data.nis || "-";
      document.getElementById('namaSiswa').innerText = data.nama;
      document.getElementById('namaSiswaFooter').innerText = data.nama;
      document.getElementById('jenis').innerText = data.jenisPembayaran;
      document.getElementById('metode').innerText = data.metode;
      document.getElementById('keterangan').innerText = "Pembayaran " + data.jenisPembayaran;
      document.getElementById('totalBayar').innerText = formatRupiah(data.jumlah);
      document.getElementById('terbilangText').innerText = `# ${terbilang(data.jumlah)} Rupiah #`;
      
      // Waktu dari createdAt
      if(data.createdAt) {
        const date = data.createdAt.toDate();
        document.getElementById('waktuBayar').innerText = date.toLocaleTimeString('id-ID') + " WIB";
      }

      // Tampilkan tanggal cetak
      document.getElementById('currentDate').innerText = new Date().toLocaleString('id-ID');

      // Jalankan Print setelah data masuk
      setTimeout(() => { window.print(); }, 1000);
    } else {
      alert("Data tidak ditemukan!");
    }
  }
</script>
</body>
</html>