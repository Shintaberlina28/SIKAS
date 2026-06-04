<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SIKAS - Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  
  <script src="https://unpkg.com/@dotlottie/player-component@latest/dist/dotlottie-player.mjs" type="module"></script>

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      height: 100vh;
      background: radial-gradient(circle at top right, #1e293b, #0f172a);
      display: flex;
      justify-content: center;
      align-items: center;
      color: white;
      overflow: hidden;
    }

    .main-wrapper {
      display: flex;
      width: 90%;
      max-width: 1000px;
      align-items: center;
      justify-content: space-between;
    }

    .hero-section {
      flex: 1;
      padding-right: 50px;
    }

    .hero-section h1 {
      font-size: 48px;
      letter-spacing: 2px;
      color: #7dd3fc;
      margin-bottom: 10px;
    }

    .hero-section h2 {
      font-size: 24px;
      font-weight: 400;
      margin-bottom: 20px;
      line-height: 1.4;
    }

    .hero-section p {
      font-size: 14px;
      color: #94a3b8;
      margin-bottom: 30px;
      max-width: 400px;
    }

    .feature-list {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .feature-item {
      display: flex;
      align-items: center;
      background: rgba(255, 255, 255, 0.03);
      padding: 12px 20px;
      border-radius: 12px;
      border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .feature-icon {
      width: 40px;
      height: 40px;
      border-radius: 8px;
      margin-right: 15px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-container {
      width: 400px;
      background: rgba(30, 41, 59, 0.7);
      padding: 40px;
      border-radius: 24px;
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
      text-align: center;
    }

    .logo-box {
      width: 50px;
      height: 50px;
      background: linear-gradient(135deg, #6366f1, #a855f7);
      border-radius: 12px;
      margin: 0 auto 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
    }

    .login-container h3 {
      font-size: 22px;
      margin-bottom: 5px;
    }

    .login-container p {
      font-size: 13px;
      color: #94a3b8;
      margin-bottom: 30px;
    }

    .input-group {
      text-align: left;
      margin-bottom: 20px;
    }

    .input-group label {
      font-size: 12px;
      color: #cbd5e1;
      margin-bottom: 8px;
      display: block;
    }

    .input-group input {
      width: 100%;
      padding: 12px 16px;
      background: #f8fafc; 
      border-radius: 10px;
      border: none;
      color: #1e293b;
      font-size: 14px;
    }

    .form-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 12px;
      margin-bottom: 25px;
      color: #94a3b8;
    }

    .form-footer a {
      color: #94a3b8;
      text-decoration: none;
    }

    .btn-login {
      width: 100%;
      padding: 14px;
      border: none;
      border-radius: 12px;
      background: linear-gradient(90deg, #3b82f6, #9333ea);
      color: white;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      transition: 0.3s;
    }

    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3);
    }

    .register-link {
      margin-top: 25px;
      font-size: 12px;
      color: #94a3b8;
    }

    .register-link a {
      color: #7dd3fc;
      text-decoration: none;
      font-weight: 600;
    }

    #aiOverlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.95);
      z-index: 9999;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      color: white;
      text-align: center;
      backdrop-filter: blur(8px);
    }

    #aiMessage {
      margin-top: 20px;
      font-size: 18px;
      font-weight: 400;
      max-width: 80%;
      line-height: 1.6;
    }

    .sivia-avatar-wrap {
      position: relative;
      width: 190px;
      height: 190px;
      margin-bottom: 10px;
    }

    .sivia-avatar-ring {
      position: absolute;
      inset: -8px;
      border: 2px solid rgba(125, 211, 252, 0.35);
      border-radius: 50%;
      animation: spinRing 10s linear infinite;
      box-shadow: 0 0 30px rgba(125, 211, 252, 0.15);
    }

    .sivia-avatar {
      width: 190px;
      height: 190px;
      border-radius: 50%;
      overflow: hidden;
      animation: floatSivia 3s ease-in-out infinite;
      filter: drop-shadow(0 18px 35px rgba(59, 130, 246, 0.35));
    }

    .sivia-avatar svg {
      width: 100%;
      height: 100%;
      display: block;
    }

    #aiStatusIcon {
      font-size: 40px;
      margin-top: 6px;
      animation: statusPop 0.7s ease;
    }

    .sivia-name {
      margin-top: 10px;
      color: #7dd3fc;
      font-size: 28px;
      letter-spacing: 1px;
    }

    .sivia-subtitle {
      font-size: 13px;
      color: #94a3b8;
      margin-top: 6px;
    }

    @keyframes floatSivia {
      0%, 100% {
        transform: translateY(0px);
      }
      50% {
        transform: translateY(-10px);
      }
    }

    @keyframes spinRing {
      from {
        transform: rotate(0deg);
      }
      to {
        transform: rotate(360deg);
      }
    }

    @keyframes statusPop {
      0% {
        transform: scale(0.6);
        opacity: 0;
      }
      100% {
        transform: scale(1);
        opacity: 1;
      }
    }

    @media (max-width: 850px) {
      .hero-section { display: none; }
      .main-wrapper { justify-content: center; }
    }
  </style>
</head>

<body>

  <div id="aiOverlay">
    <div class="sivia-avatar-wrap">
      <div class="sivia-avatar-ring"></div>

      <div class="sivia-avatar" id="aiIcon">
        <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <linearGradient id="bgGrad" x1="0" y1="0" x2="1" y2="1">
              <stop offset="0%" stop-color="#60a5fa"/>
              <stop offset="100%" stop-color="#a855f7"/>
            </linearGradient>

            <linearGradient id="hairGrad" x1="0" y1="0" x2="1" y2="1">
              <stop offset="0%" stop-color="#111827"/>
              <stop offset="100%" stop-color="#374151"/>
            </linearGradient>

            <linearGradient id="dressGrad" x1="0" y1="0" x2="1" y2="1">
              <stop offset="0%" stop-color="#2563eb"/>
              <stop offset="100%" stop-color="#7c3aed"/>
            </linearGradient>
          </defs>

          <circle cx="100" cy="100" r="92" fill="url(#bgGrad)" opacity="0.20"/>
          <circle cx="100" cy="100" r="82" fill="#0f172a" opacity="0.70"/>

          <path d="M58 165c10-22 31-35 42-35s32 13 42 35" fill="url(#dressGrad)"/>
          <ellipse cx="100" cy="168" rx="42" ry="24" fill="url(#dressGrad)"/>

          <path d="M56 90c0-30 20-58 44-58s44 28 44 58c0 18-3 33-8 44H64c-5-11-8-26-8-44z" fill="url(#hairGrad)"/>

          <rect x="91" y="112" width="18" height="20" rx="8" fill="#f5c7b3"/>
          <ellipse cx="100" cy="86" rx="34" ry="38" fill="#f8d2c2"/>

          <path d="M68 79c6-24 21-39 40-39 18 0 33 16 36 37-10-9-23-14-42-14-13 0-24 4-34 16z" fill="url(#hairGrad)"/>

          <path d="M67 86c0-9 2-16 5-23-10 9-14 22-14 34 0 10 3 21 9 30l8-6c-5-10-8-21-8-35z" fill="url(#hairGrad)"/>
          <path d="M133 86c0-9-2-16-5-23 10 9 14 22 14 34 0 10-3 21-9 30l-8-6c5-10 8-21 8-35z" fill="url(#hairGrad)"/>

          <ellipse cx="88" cy="88" rx="3.2" ry="4.2" fill="#1f2937"/>
          <ellipse cx="112" cy="88" rx="3.2" ry="4.2" fill="#1f2937"/>

          <path d="M81 80c4-3 8-4 13-2" stroke="#5b463f" stroke-width="2" fill="none" stroke-linecap="round"/>
          <path d="M106 78c5-2 9-1 13 2" stroke="#5b463f" stroke-width="2" fill="none" stroke-linecap="round"/>

          <path d="M92 102c4 4 12 4 16 0" stroke="#c26b7a" stroke-width="2.5" fill="none" stroke-linecap="round"/>

          <ellipse cx="76" cy="97" rx="5" ry="3" fill="#f9a8d4" opacity="0.35"/>
          <ellipse cx="124" cy="97" rx="5" ry="3" fill="#f9a8d4" opacity="0.35"/>
        </svg>
      </div>
    </div>

    <div id="aiStatusIcon">🤖</div>

    <h3 class="sivia-name">SIVIA</h3>
    <p class="sivia-subtitle">SIKAS Virtual Assistant</p>

    <p id="aiMessage"></p>
  </div>

  <div class="main-wrapper">
    <div class="hero-section">
      <h1>SIKAS</h1>
      <h2>Sistem Informasi Keuangan<br>& Administrasi Sekolah</h2>
      <p>Platform modern untuk mengelola keuangan sekolah dengan mudah dan efisien</p>
      
      <div class="feature-list">
        <div class="feature-item" style="cursor: pointer;" onclick="fiturInfo('spp')">
          <div class="feature-icon" style="background: #2563eb;">$</div>
          <div>
            <div style="font-size: 14px; font-weight: 600;">Pembayaran SPP</div>
            <div style="font-size: 11px; color: #94a3b8;">Kelola pembayaran siswa secara real-time</div>
          </div>
        </div>

        <div class="feature-item" style="cursor: pointer;" onclick="fiturInfo('laporan')">
          <div class="feature-icon" style="background: #9333ea;">📊</div>
          <div>
            <div style="font-size: 14px; font-weight: 600;">Laporan Lengkap</div>
            <div style="font-size: 11px; color: #94a3b8;">Dashboard dan laporan keuangan detail</div>
          </div>
        </div>

        <div class="feature-item" style="cursor: pointer;" onclick="fiturInfo('user')">
          <div class="feature-icon" style="background: #10b981;">👥</div>
          <div>
            <div style="font-size: 14px; font-weight: 600;">Multi User Role</div>
            <div style="font-size: 11px; color: #94a3b8;">Admin, Bendahara, TU, Kepala Sekolah</div>
          </div>
        </div>
      </div>
    </div>

    <div class="login-container">
      <div class="logo-box">↪</div>
      <h3>Selamat Datang</h3>
      <p>Silakan login untuk melanjutkan</p>

      <div class="input-group">
        <label>Email</label>
        <input type="email" id="email" placeholder="admin@demo.com">
      </div>

      <div class="input-group">
        <label>Password</label>
        <input type="password" id="password" placeholder="••••••••">
      </div>

      <div class="form-footer">
        <label><input type="checkbox"> Ingat saya</label>
        <a href="#">Lupa password?</a>
      </div>

      <button class="btn-login" onclick="login()">
        Masuk <span>→</span>
      </button>

      <div class="register-link">
        Belum punya akun? <a href="#">Daftar sekarang</a>
      </div>
    </div>
  </div>

  <script type="module">
  import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
  import { getAuth, signInWithEmailAndPassword } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-auth.js";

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

  function loadVoices() {
    return new Promise((resolve) => {
      let voices = window.speechSynthesis.getVoices();

      if (voices.length > 0) {
        resolve(voices);
        return;
      }

      window.speechSynthesis.onvoiceschanged = () => {
        voices = window.speechSynthesis.getVoices();
        resolve(voices);
      };

      setTimeout(() => {
        resolve(window.speechSynthesis.getVoices());
      }, 1200);
    });
  }

  async function getBestIndonesianVoice() {
    const voices = await loadVoices();

    const exactIndonesianNatural = voices.find((voice) => {
      const name = voice.name.toLowerCase();
      const lang = voice.lang.toLowerCase();

      return (
        lang === "id-id" &&
        (
          name.includes("natural") ||
          name.includes("online") ||
          name.includes("neural") ||
          name.includes("gadis") ||
          name.includes("ardi") ||
          name.includes("google")
        )
      );
    });

    if (exactIndonesianNatural) return exactIndonesianNatural;

    const anyIndonesian = voices.find((voice) => {
      const name = voice.name.toLowerCase();
      const lang = voice.lang.toLowerCase();

      return (
        lang.includes("id") ||
        name.includes("indonesia") ||
        name.includes("indonesian") ||
        name.includes("gadis") ||
        name.includes("ardi")
      );
    });

    if (anyIndonesian) return anyIndonesian;

    const naturalFallback = voices.find((voice) => {
      const name = voice.name.toLowerCase();

      return (
        name.includes("natural") ||
        name.includes("online") ||
        name.includes("neural") ||
        name.includes("aria") ||
        name.includes("zira") ||
        name.includes("female")
      );
    });

    if (naturalFallback) return naturalFallback;

    return voices[0] || null;
  }

  async function speakAI(text) {
    return new Promise(async (resolve) => {
      if (!("speechSynthesis" in window)) {
        resolve();
        return;
      }

      const synth = window.speechSynthesis;
      synth.cancel();

      const utterThis = new SpeechSynthesisUtterance(text);
      const selectedVoice = await getBestIndonesianVoice();

      if (selectedVoice) {
        utterThis.voice = selectedVoice;
        utterThis.lang = selectedVoice.lang || "id-ID";
      } else {
        utterThis.lang = "id-ID";
      }

      // Lebih pelan dan lebih natural
      utterThis.rate = 0.78;
      utterThis.pitch = 0.95;
      utterThis.volume = 1;

      let sudahSelesai = false;
      let sudahMulai = false;

      function selesaiBicara() {
        if (sudahSelesai) return;
        sudahSelesai = true;
        clearInterval(cekSelesai);
        clearTimeout(pengamanAkhir);
        resolve();
      }

      utterThis.onstart = () => {
        sudahMulai = true;
      };

      utterThis.onend = () => {
        selesaiBicara();
      };

      utterThis.onerror = () => {
        selesaiBicara();
      };

      synth.speak(utterThis);

      // Cek berkala: pindah halaman hanya kalau browser sudah tidak speaking
      const cekSelesai = setInterval(() => {
        if (sudahMulai && !synth.speaking) {
          selesaiBicara();
        }
      }, 300);

      // Pengaman dibuat sangat panjang supaya tidak memotong suara
      const durasiAman = Math.max(25000, text.length * 230);
      const pengamanAkhir = setTimeout(() => {
        selesaiBicara();
      }, durasiAman);
    });
  }

  async function triggerAI(status, userEmail) {
    const overlay = document.getElementById("aiOverlay");
    const aiStatusIcon = document.getElementById("aiStatusIcon");
    const message = document.getElementById("aiMessage");

    overlay.style.display = "flex";

    if (status === "success") {
      aiStatusIcon.innerText = "✅";

      if (userEmail === "bendahara@gmail.com") {
        const msg = "Halo, saya SIVIA, asisten virtual SIKAS. Autentikasi berhasil.";
        message.innerText = msg;

        await speakAI(msg);

        setTimeout(() => {
          window.location.href = "laporan_keuangan.php?role=bendahara";
        }, 1200);

      } else {
        const msg = "Halo, saya SIVIA, asisten virtual SIKAS. Autentikasi berhasil. Selamat datang di dashboard SIKAS.";
        message.innerText = msg;

        await speakAI(msg);

        setTimeout(() => {
          window.location.href = "dashboard.php";
        }, 1200);
      }

    } else {
      aiStatusIcon.innerText = "❌";

      const msg = "Halo, saya SIVIA. Autentikasi belum berhasil. Mohon periksa kembali email dan kata sandi Anda, lalu coba lagi.";
      message.innerText = msg;

      await speakAI(msg);

      setTimeout(() => {
        overlay.style.display = "none";
      }, 1200);
    }
  }

  window.login = function() {
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;

    if (!email || !password) {
      alert("Isi email dan password!");
      return;
    }

    if (email === "bendahara@gmail.com" && password === "bendahara123") {
      triggerAI("success", email);
      return;
    }

    if (email === "admin@demo.com" && password === "admin123") {
      triggerAI("success", email);
      return;
    }

    signInWithEmailAndPassword(auth, email, password)
      .then(() => {
        triggerAI("success", email);
      })
      .catch((error) => {
        triggerAI("error", "");
        console.error("Login Gagal: " + error.message);
      });
  };

  window.fiturInfo = async function(type) {
    const overlay = document.getElementById("aiOverlay");
    const aiStatusIcon = document.getElementById("aiStatusIcon");
    const message = document.getElementById("aiMessage");

    let msg = "Halo, saya SIVIA, asisten virtual SIKAS. Sistem ini membantu digitalisasi administrasi dan keuangan sekolah.";

    if (type === "spp") {
      msg = "Halo, saya SIVIA. Fitur Pembayaran SPP membantu admin mencatat pembayaran siswa secara digital dan real-time.";
    }

    if (type === "laporan") {
      msg = "Halo, saya SIVIA. Fitur Laporan Lengkap membantu sekolah melihat ringkasan transaksi dan laporan keuangan secara lebih mudah.";
    }

    if (type === "user") {
      msg = "Halo, saya SIVIA. Fitur Multi User Role dirancang untuk mendukung akses pengguna seperti admin, bendahara, tata usaha, dan kepala sekolah.";
    }

    aiStatusIcon.innerText = "💬";
    message.innerText = msg;
    overlay.style.display = "flex";

    await speakAI(msg);

    setTimeout(() => {
      overlay.style.display = "none";
    }, 1200);
  };

  document.getElementById("email").addEventListener("keydown", function(e) {
    if (e.key === "Enter") {
      login();
    }
  });

  document.getElementById("password").addEventListener("keydown", function(e) {
    if (e.key === "Enter") {
      login();
    }
  });

  if ("speechSynthesis" in window) {
    window.speechSynthesis.getVoices();
  }
</script>
</script>
</script>
</body>
</html