<?php
/**
 * Mail helper - AltinButiku
 * Uses PHPMailer with Gmail SMTP
 */
require_once ROOT_PATH . '/vendor/autoload.php';
require_once ROOT_PATH . '/includes/email-templates.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function getMailer() {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = defined('SMTP_HOST') ? SMTP_HOST : 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = defined('SMTP_USER') ? SMTP_USER : '';
    $mail->Password   = defined('SMTP_PASS') ? SMTP_PASS : '';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = defined('SMTP_PORT') ? SMTP_PORT : 587;
    $mail->CharSet    = 'UTF-8';
    $mail->setFrom(defined('SMTP_USER') ? SMTP_USER : 'noreply@localhost', defined('SMTP_FROM_NAME') ? SMTP_FROM_NAME : SITE_NAME);
    $mail->addReplyTo(defined('SHOP_EMAIL') ? SHOP_EMAIL : SMTP_USER ?? '', SITE_NAME);
    return $mail;
}

function sendMail($to, $subject, $bodyHtml, $bodyText = null) {
    try {
        $mail = getMailer();
        $mail->addAddress($to);
        $mail->Subject = $subject;
        $mail->isHTML(true);
        $mail->Body = $bodyHtml;
        if ($bodyText) $mail->AltBody = $bodyText;
        return $mail->send();
    } catch (Exception $e) {
        error_log('Mail error: ' . $e->getMessage());
        return false;
    }
}

function sendContactMail($senderName, $senderEmail, $messageText) {
    try {
        $mail = getMailer();
        $mail->clearReplyTos();
        $mail->addReplyTo($senderEmail, $senderName);
        $mail->addAddress(defined('SHOP_EMAIL') ? SHOP_EMAIL : SMTP_USER);
        $mail->Subject = 'Contact Form - ' . SITE_NAME;
        $mail->isHTML(true);
        $mail->Body = templateContactMessage($senderName, $senderEmail, $messageText);
        $mail->AltBody = "New Contact Message\nName: {$senderName}\nEmail: {$senderEmail}\n\n{$messageText}";
        return $mail->send();
    } catch (Exception $e) {
        error_log('Contact mail error: ' . $e->getMessage());
        return false;
    }
}
