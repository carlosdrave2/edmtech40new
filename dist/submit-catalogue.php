<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

//dotenv
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__.'/../'); // Specify the path to the .env file
$dotenv->load();

// Check for POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Check the extra field
    if (!empty($_POST['extra_field'])) {
        // If extra_field is filled, assume it is a spam submission
        echo "Spam detected!";
        exit;
    }

    // You should validate the ReCaptcha response here!

    if (!empty($_POST['email']) && 
        filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) && 
        !empty($_POST['company'])) {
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
            //$mail->setFrom('no-reply@edmtech.pt', 'Mailer');
            $mail->setFrom('form@edmtech.pt', 'From Company: '. htmlspecialchars($_POST['company']));
            $mail->addAddress('carlos.correia@edmtech.pt', 'Carlos Correia');
            $mail->addAddress('salesforms@edmtech.pt', 'Carlos Correia');

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Email do fomulário do catálogo. Origem: '. htmlspecialchars($_POST['company']);
            $mail->Body = "Name: " . htmlspecialchars($_POST['fname']) . "<br/>" .
                "Last Name: " . htmlspecialchars($_POST['lname']) . "<br/>" .
                "Email: " . htmlspecialchars($_POST['email']) . "<br/>" .
                "Empresa: " . htmlspecialchars($_POST['company']);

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
