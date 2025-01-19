<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

//dotenv
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__.'/../'); // Specify the path to the .env file
$dotenv->load();



// Check for POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // You should validate the ReCaptcha response here!

    if (!empty($_POST['email']) && filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) && !empty($_POST['message'])) {
        // Create an instance; passing `true` enables exceptions
        $mail = new PHPMailer(true);
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = ($_ENV["PHPMAILER_HOST"]);
            $mail->SMTPAuth = true;
            $mail->Username = ($_ENV["PHPMAILER_USERNAME"]);  // Consider using environment variables
            $mail->Password = ($_ENV["PHPMAILER_PASSWORD"]);  // Consider using environment variables
            $mail->SMTPSecure = "tls";
            $mail->Port = 587;
            $mail->CharSet = 'UTF-8';

            // Recipients
            $mail->setFrom('no-reply@edmtech.pt', 'Mailer');
            $mail->addAddress('carlos.correia@edmtech.pt', 'Carlos Correia');

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Email do fomulário de contacto em edmtech.com';
            $mail->Body = "Nome: " . htmlspecialchars($_POST['fname']) . "<br/>" .
                "Apelido: " . htmlspecialchars($_POST['lname']) . "<br/>" .
                "Email: " . htmlspecialchars($_POST['email']) . "<br/>" .
                "Telefone: " . htmlspecialchars($_POST['phone']) . "<br/>" .
                "Mensagem: " . htmlspecialchars($_POST['message']) .  "<br/>" .
                "Data: " . htmlspecialchars($_POST['date']) .  "<br/>" .
                "Tensão Nominal: " . htmlspecialchars($_POST['tension']) . "<br/>" .
                "Capacidade Nominal: " . htmlspecialchars($_POST['nomcap']) . "<br/>" ;


            $mail->send();
            echo "Email sent successfully!";
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        echo "Invalid Data!";
    }
}
?>
