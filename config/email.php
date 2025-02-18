<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php'; // Pastikan PHPMailer sudah terinstal

function sendEmail($to, $subject, $message) {
    $mail = new PHPMailer(true);

    try {
        // Aktifkan debug mode (hanya untuk pengujian)
        // $mail->SMTPDebug = 2; // 0 = off, 1 = client, 2 = client & server
        // $mail->Debugoutput = function ($str, $level) {
        //     echo "<script>console.log('PHPMailer: " . addslashes($str) . "');</script>";
        // };

        // Konfigurasi SMTP
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; 
        $mail->SMTPAuth = true;
        $mail->Username = 'adamfarid285@gmail.com'; // Ganti dengan email pengirim
        $mail->Password = 'brxt sxgn fflf nuln'; // Ganti dengan App Password (bukan password biasa)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Pengaturan email
        $mail->setFrom('adamfarid285@gmail.com', 'Staedtler Project Management');
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $message;

        // Kirim email
        $mail->send();
        echo "<script>console.log('Email berhasil dikirim ke: " . addslashes($to) . "');</script>";
        return true;
    } catch (Exception $e) {
        error_log("Email gagal dikirim: {$mail->ErrorInfo}");
        echo "<script>console.log('Email gagal dikirim: " . addslashes($mail->ErrorInfo) . "');</script>";
        return false;
    }
}
