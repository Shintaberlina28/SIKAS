<?php
header('Content-Type: application/json; charset=utf-8');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function json_response($success, $message, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode([
        'success' => $success,
        'message' => $message
    ]);
    exit;
}

function rupiah($angka) {
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Metode request tidak valid.', 405);
}

$autoload = __DIR__ . '/vendor/autoload.php';
if (!file_exists($autoload)) {
    json_response(false, 'PHPMailer belum terpasang. Jalankan perintah: composer require phpmailer/phpmailer', 500);
}
require $autoload;

$configPath = __DIR__ . '/smtp_config.php';
if (!file_exists($configPath)) {
    json_response(false, 'File konfigurasi SMTP tidak ditemukan.', 500);
}

$config = require $configPath;
$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    json_response(false, 'Format data tidak valid.', 400);
}

$nis = trim($input['nis'] ?? '');
$nama = trim($input['nama'] ?? '');
$emailWali = trim($input['emailWali'] ?? '');
$jenisPembayaran = trim($input['jenisPembayaran'] ?? 'Pembayaran Sekolah');
$totalTagihan = (float) ($input['totalTagihan'] ?? 0);
$totalBayar = (float) ($input['totalBayar'] ?? 0);
$sisaTunggakan = (float) ($input['sisaTunggakan'] ?? 0);
$status = trim($input['status'] ?? 'BELUM LUNAS');

if ($nis === '' || $nama === '' || $emailWali === '') {
    json_response(false, 'NIS, nama siswa, dan email wali wajib tersedia.', 400);
}

if (!filter_var($emailWali, FILTER_VALIDATE_EMAIL)) {
    json_response(false, 'Format email wali murid tidak valid.', 400);
}

if ($sisaTunggakan <= 0) {
    json_response(false, 'Siswa ini tidak memiliki sisa tunggakan.', 400);
}

if (($config['username'] ?? '') === 'emailsekolah@gmail.com' || ($config['password'] ?? '') === 'APP_PASSWORD_16_DIGIT') {
    json_response(false, 'Konfigurasi SMTP masih default. Ubah smtp_config.php terlebih dahulu.', 500);
}

$subject = 'Pengingat Pembayaran ' . $jenisPembayaran . ' - ' . $nama;
$tanggal = date('d-m-Y');

$body = '
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pengingat Pembayaran</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1f2937; line-height: 1.6;">
  <h2 style="color:#2563eb;">Pengingat Pembayaran Sekolah</h2>
  <p>Yth. Bapak/Ibu Wali Murid,</p>
  <p>Melalui email ini, kami menginformasikan bahwa siswa berikut masih memiliki sisa pembayaran administrasi sekolah:</p>
  <table style="border-collapse: collapse; width: 100%; max-width: 600px;">
    <tr><td style="padding:8px; border:1px solid #e5e7eb;">NIS</td><td style="padding:8px; border:1px solid #e5e7eb;"><b>' . htmlspecialchars($nis) . '</b></td></tr>
    <tr><td style="padding:8px; border:1px solid #e5e7eb;">Nama Siswa</td><td style="padding:8px; border:1px solid #e5e7eb;"><b>' . htmlspecialchars($nama) . '</b></td></tr>
    <tr><td style="padding:8px; border:1px solid #e5e7eb;">Jenis Pembayaran</td><td style="padding:8px; border:1px solid #e5e7eb;">' . htmlspecialchars($jenisPembayaran) . '</td></tr>
    <tr><td style="padding:8px; border:1px solid #e5e7eb;">Total Tagihan</td><td style="padding:8px; border:1px solid #e5e7eb;">' . rupiah($totalTagihan) . '</td></tr>
    <tr><td style="padding:8px; border:1px solid #e5e7eb;">Sudah Dibayar</td><td style="padding:8px; border:1px solid #e5e7eb;">' . rupiah($totalBayar) . '</td></tr>
    <tr><td style="padding:8px; border:1px solid #e5e7eb;">Sisa Tunggakan</td><td style="padding:8px; border:1px solid #e5e7eb; color:#dc2626;"><b>' . rupiah($sisaTunggakan) . '</b></td></tr>
    <tr><td style="padding:8px; border:1px solid #e5e7eb;">Status</td><td style="padding:8px; border:1px solid #e5e7eb;">' . htmlspecialchars($status) . '</td></tr>
  </table>
  <p>Mohon Bapak/Ibu dapat segera melakukan konfirmasi atau penyelesaian pembayaran kepada pihak administrasi sekolah.</p>
  <p>Terima kasih atas perhatian dan kerja samanya.</p>
  <p>Hormat kami,<br><b>Administrasi Sekolah</b><br>SIKAS</p>
  <p style="font-size:12px; color:#6b7280;">Email ini dikirim otomatis oleh Sistem Informasi Keuangan dan Administrasi Sekolah pada ' . $tanggal . '.</p>
</body>
</html>';

$altBody = "Pengingat Pembayaran Sekolah\n\n" .
    "NIS: {$nis}\n" .
    "Nama Siswa: {$nama}\n" .
    "Jenis Pembayaran: {$jenisPembayaran}\n" .
    "Total Tagihan: " . rupiah($totalTagihan) . "\n" .
    "Sudah Dibayar: " . rupiah($totalBayar) . "\n" .
    "Sisa Tunggakan: " . rupiah($sisaTunggakan) . "\n" .
    "Status: {$status}\n\n" .
    "Mohon segera melakukan konfirmasi atau penyelesaian pembayaran kepada pihak administrasi sekolah.";

try {
    $mail = new PHPMailer(true);
    $mail->CharSet = 'UTF-8';
    $mail->isSMTP();
    $mail->Host = $config['host'];
    $mail->SMTPAuth = true;
    $mail->Username = $config['username'];
    $mail->Password = $config['password'];

    $encryption = strtolower($config['encryption'] ?? 'ssl');
    if ($encryption === 'tls') {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    } else {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    }

    $mail->Port = (int) $config['port'];
    $mail->setFrom($config['from_email'], $config['from_name']);
    $mail->addAddress($emailWali, 'Wali Murid ' . $nama);
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = $body;
    $mail->AltBody = $altBody;

    $mail->send();
    json_response(true, 'Reminder pembayaran berhasil dikirim ke ' . $emailWali . '.');
} catch (Exception $e) {
    json_response(false, 'Email gagal dikirim. Detail: ' . $mail->ErrorInfo, 500);
}
