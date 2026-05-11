<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php';

function sendMail($to, $subject, $message)
{
    $mail = new PHPMailer(true);

    try {

        // ───── SMTP CONFIG ─────
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;

        // 🔴 CHANGE THESE:
        $mail->Username   = 'YOUR_EMAIL@gmail.com';
        $mail->Password   = 'YOUR_APP_PASSWORD';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // ───── SENDER ─────
        $mail->setFrom('YOUR_EMAIL@gmail.com', 'Subuco Retreat');
        $mail->addAddress($to);

        // ───── CONTENT ─────
        $mail->isHTML(true);
        $mail->Subject = $subject;

        $mail->Body = "
            <div style='font-family:Arial'>
                <h2 style='color:#28a745;'>Subuco Retreat</h2>
                <p>{$message}</p>
                <hr>
                <small>This is an automated message.</small>
            </div>
        ";

        $mail->send();
        return true;

    } catch (Exception $e) {
        return "Mailer Error: " . $mail->ErrorInfo;
    }
}