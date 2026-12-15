<?php
require_once __DIR__ . '/../src/utils/autoloader.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

const MAIL_CONFIGURATION_FILE = __DIR__ . '/../config/mail.ini';

// 1. Lire la configuration
$config = parse_ini_file(MAIL_CONFIGURATION_FILE, true);

if (!$config) {
    throw new Exception("Erreur lors de la lecture du fichier de configuration : " . MAIL_CONFIGURATION_FILE);
}

$host = $config['host'];
$port = filter_var($config['port'], FILTER_VALIDATE_INT);
$authentication = filter_var($config['authentication'], FILTER_VALIDATE_BOOLEAN);
$username = $config['username'];
$password = $config['password'];
$from_email = $config['from_email'];
$from_name = $config['from_name'];

// 2. Préparer PHPMailer
$mail = new PHPMailer(true); // true = lancer une exception en cas d'erreur

try {
    // Connexion au serveur SMTP
    $mail->isSMTP();
    $mail->Host = $host;
    $mail->Port = $port;
    $mail->SMTPAuth = $authentication;
    if ($authentication) {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Username = $username;
        $mail->Password = $password;
    }
    $mail->CharSet = "UTF-8";   // pour les accents
    $mail->Encoding = "base64";

    // 3. Expéditeur et destinataire
    $mail->setFrom($from_email, $from_name);
    $mail->addAddress('test@example.com', 'Utilisateur Test');

    // 4. Contenu de l'e-mail
    $mail->isHTML(true);
    $mail->Subject = 'Test SportNiche';
    $mail->Body = '<h1>Ça marche !</h1><p>Premier e-mail envoyé depuis <b>SportNiche</b>.</p>';
    $mail->AltBody = "Ça marche ! Premier e-mail envoyé depuis SportNiche.";

    // 5. Envoyer
    $mail->send();
    echo 'E-mail envoyé !';
} catch (Exception $e) {
    echo "L'e-mail n'a pas pu être envoyé. Erreur : {$mail->ErrorInfo}";
}
