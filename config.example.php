<?php
/**
 * config.example.php - TEMPLATE FILE
 * 
 * Copy this file to config.php and fill in your real credentials.
 * DO NOT COMMIT config.php — it contains sensitive data.
 * This example shows how to structure your SMTP and email settings.
 */

// Email where contact form submissions will be sent
$siteOwnerEmail = 'your-email@example.com';

// SMTP Configuration for PHPMailer
// Leave these as examples; copy to config.php and update with real values

// For Gmail:
// - Host: smtp.gmail.com
// - Port: 587 (TLS) or 465 (SSL)
// - User: your-email@gmail.com
// - Pass: Your App Password (NOT your Gmail password if you have 2FA)
// - Secure: 'tls' for port 587, 'ssl' for port 465

$smtpHost = 'smtp.example.com';
$smtpPort = 587;
$smtpUser = 'smtp-user@example.com';
$smtpPass = 'your-smtp-password-here';
$smtpSecure = 'tls'; // 'tls' or 'ssl'

// Optional: sender name and address
$fromName = 'Portfolio Contact';
$fromEmail = 'smtp-user@example.com'; // usually same as $smtpUser
