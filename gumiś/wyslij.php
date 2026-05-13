<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    // konfiguracja SMTP (Gmail)
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'domidp140503@gmail.com';
    $mail->Password = 'nbdu uxdb dlmt sbez'; // ważne!
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // dane maila
    $mail->setFrom('domidp140503@gmail.com');
    $mail->addAddress('domidp140503@gmail.com');

    // dane z formularza
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $email = $_POST['email'] ?? '';
    $factory = $_POST['factory'] ?? '';
    $topic = $_POST['topic'] ?? '';
    $message = $_POST['message'] ?? '';
    


    $mail->Subject = 'Nowe zgloszenie z formularza';

        $mail->Body =
        "Imie: $name\n" .
        "Telefon: $phone\n" .
        "Email: $email\n" .
        "Firma: $factory\n" .
        "Temat: $topic\n\n" .
        "Wiadomosc:\n$message";

    $mail->send();

    echo "✅ Dziękujemy! Wiadomość została wysłana. Odpiszemy lub oddzwonimy w ciągu 24h.";

    } 
    catch (Exception $e) {

        echo "❌ Blad: {$mail->ErrorInfo}";
    }
?>