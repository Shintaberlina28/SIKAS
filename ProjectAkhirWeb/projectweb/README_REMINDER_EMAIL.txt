CARA MENGAKTIFKAN FITUR AUTO REMINDER EMAIL SIKAS

1. Letakkan folder projectweb di htdocs XAMPP.
   Contoh: C:\xampp\htdocs\projectweb

2. Buka terminal/CMD di folder projectweb.

3. Install PHPMailer dengan Composer:
   composer require phpmailer/phpmailer

   Setelah berhasil, folder vendor/ akan muncul di projectweb.

4. Buka file smtp_config.php, lalu ubah:
   - username
   - password
   - from_email

   Jika memakai Gmail, gunakan App Password, bukan password Gmail biasa.

5. Buka halaman siswa.php, lalu isi Email Wali Murid pada data siswa.

6. Buka halaman tunggakan_uang_gedung.php.
   Pada siswa yang statusnya BELUM BAYAR atau BELUM LUNAS, klik tombol "Kirim".

7. Kalau berhasil, akan muncul pesan: Reminder pembayaran berhasil dikirim.

Catatan:
- Jangan upload smtp_config.php yang berisi password asli ke internet.
- Kalau masih error, cek koneksi internet, akun Gmail/App Password, dan pastikan Composer sudah menghasilkan folder vendor/.
