<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer
require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

/**
 * Send payment success email
 */
function sendPaymentEmail($toEmail, $customerName, $amount, $receiptId, $receiptHtml)
{
    $mail = new PHPMailer(true);

    try {
        // Gmail SMTP configuration
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'wad.project.notify@gmail.com';        // <-- change this
        $mail->Password   = 'prrpbjydgeqgjfgb';   // <-- change this
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Email headers
        $mail->setFrom('wad.project.notify@gmail.com', 'Maison Du Cafe');
        $mail->addAddress($toEmail, $customerName);

        // Email content
        $mail->isHTML(true);
        $mail->Subject = 'Payment Successful - Maison Du Cafe';
        $mail->Body = "
            <h2>Payment Successful</h2>
            <p>Dear <strong>{$customerName}</strong>,</p>
            <p>Your payment has been successfully processed.</p>
            <p><strong>Receipt ID:</strong> {$receiptId}</p>
            <p><strong>Amount Paid:</strong> RM {$amount}</p>
            <br>
            <p>Thank you for shopping with <strong>Maison Du Café</strong>.</p>
        ".
        $receiptHtml;

        $mail->send();
        return true;

    } catch (Exception $e) {
        // Optional: log error
        // error_log($mail->ErrorInfo);
        return false;
    }
}
