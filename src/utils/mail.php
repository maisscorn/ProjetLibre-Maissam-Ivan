<?php
// Fonction réutilisable pour envoyer un e-mail avec PHPMailer (cours 10)
require_once __DIR__ . '/autoloader.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

const MAIL_CONFIGURATION_FILE = __DIR__ . '/../../config/mail.ini';

/**
 * Envoie un e-mail. Retourne true si l'envoi a réussi, false sinon.
 */
function envoyerEmail(string $destinataire, string $nomDestinataire, string $sujet, string $html, string $texte): bool {
        if (!file_exists(MAIL_CONFIGURATION_FILE)) {
        error_log("Fichier manquant : " . MAIL_CONFIGURATION_FILE);
        return false;
    }
    // 1. Lire la configuration (mail.ini)
    $config = parse_ini_file(MAIL_CONFIGURATION_FILE, true);
    if (!$config) {
        error_log("Impossible de lire " . MAIL_CONFIGURATION_FILE);
        return false;
    }

    $mail = new PHPMailer(true);

    try {
        // 2. Connexion au serveur SMTP
        $mail->isSMTP();
        $mail->Host = $config['host'];
        $mail->Port = filter_var($config['port'], FILTER_VALIDATE_INT);
        $mail->SMTPAuth = filter_var($config['authentication'], FILTER_VALIDATE_BOOLEAN);
        if ($mail->SMTPAuth) {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Username = $config['username'];
            $mail->Password = $config['password'];
        }
        $mail->CharSet = "UTF-8";
        $mail->Encoding = "base64";

        // 3. Expéditeur et destinataire
        $mail->setFrom($config['from_email'], $config['from_name']);
        $mail->addAddress($destinataire, $nomDestinataire);

        // 4. Contenu
        $mail->isHTML(true);
        $mail->Subject = $sujet;
        $mail->Body = $html;
        $mail->AltBody = $texte;

        $mail->send();
        return true;
    } catch (Exception $e) {
        // On note l'erreur pour nous, sans l'afficher à l'utilisateur
        error_log("Erreur d'envoi d'e-mail : " . $mail->ErrorInfo);
        return false;
    }
}
