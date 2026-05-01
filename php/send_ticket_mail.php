<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';
require '../PHPMailer/Exception.php';

if (!isset($_SESSION['visitor_email'])) {
    return;
}

$visitorEmail = $_SESSION['visitor_email'];
$visitorName  = $_SESSION['visitor_name'];
$visitDate    = $_SESSION['visit_date'];
$totalAmount  = $_SESSION['total_amount'];

$mail = new PHPMailer(true);

try {

    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'smartzoo.official@gmail.com';
    $mail->Password   = 'nqbuwvudovdlszqd';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('smartzoo.official@gmail.com', 'Smart Zoo');
    $mail->addAddress($visitorEmail, $visitorName);

    $mail->isHTML(true);
    $mail->Subject = "🎟 Booking Confirmed - Smart Zoo";

    $mail->Body = "
        <h2>Hello {$visitorName},</h2>
        <p>Your booking has been confirmed successfully.</p>
        <p><strong>Visit Date:</strong> {$visitDate}</p>
        <p><strong>Total Amount:</strong> ₹{$totalAmount}</p>
        <br>
        <p>Thank you for choosing Smart Zoo 🦁</p>
    ";

    $mail->send();

} catch (Exception $e) {
    echo "Mail Error: " . $mail->ErrorInfo;
}
?>
