<?php
require_once '../includes/mailer.php';

$result = sendMail(
    "yourtest@gmail.com",
    "PHPMailer Test",
    "If you received this, it's working 🎉"
);

echo $result === true ? "Email sent successfully" : $result;