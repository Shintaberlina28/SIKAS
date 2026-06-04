<?php
/**
 * Konfigurasi SMTP untuk fitur Auto Reminder SIKAS.
 *
 * Penting:
 * - Jangan upload file ini ke publik jika berisi password asli.
 * - Untuk Gmail, gunakan App Password, bukan password login Gmail biasa.
 */

return [
    'host' => 'smtp.gmail.com',
    'username' => 'sikasreminder@gmail.com',
    'password' => 'utkx pklx mscb eunz',
    'port' => 587,
    'encryption' => 'tls',// ssl untuk port 465, tls untuk port 587
    'from_email' => 'sikasreminder@gmail.com',
    'from_name' => 'SIKAS - SMK Sugihwaras Bojonegoro'
];
