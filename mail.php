<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Simple includes - all files in same folder
require 'Exception.php';
require 'PHPMailer.php';
require 'SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"] ?? '');
    $email = htmlspecialchars($_POST["email"] ?? '');
    $subject = htmlspecialchars($_POST["subject"] ?? '');
    $message = htmlspecialchars($_POST["message"] ?? '');

    // Validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid email address.']);
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        // SMTP settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'muhammedarshaque1999@gmail.com';       // Your Gmail
        $mail->Password   = 'vcfzpueulxjuxjme'; // Your App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Sender & recipient
        $mail->setFrom('muhammedarshaque1999@gmail.com', 'Fortwall Website Contact');
        $mail->addAddress('muhammedarshaque1999@gmail.com'); // Where you want to receive messages
        $mail->addReplyTo($email, $name); // Allow direct reply to sender

        // Email content
        $mail->isHTML(true);
        $mail->Subject = "🔔 New Contact from Fortwall: " . $subject;
        $mail->Body    = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
                .field { margin-bottom: 15px; padding: 10px; background-color: #f8f9fa; border-left: 4px solid #007bff; }
                .label { font-weight: bold; color: #495057; }
                .value { margin-top: 5px; }
                .footer { margin-top: 30px; padding: 15px; background-color: #e9ecef; border-radius: 8px; font-size: 12px; color: #6c757d; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2 style='color: #007bff; margin: 0;'>New Contact Form Submission</h2>
                    <p style='margin: 5px 0 0 0;'>Fortwall Group Website</p>
                </div>
                
                <div class='field'>
                    <div class='label'>👤 Name:</div>
                    <div class='value'>$name</div>
                </div>
                
                <div class='field'>
                    <div class='label'>📧 Email:</div>
                    <div class='value'>$email</div>
                </div>
                
                <div class='field'>
                    <div class='label'>📝 Subject:</div>
                    <div class='value'>$subject</div>
                </div>
                
                <div class='field'>
                    <div class='label'>💬 Message:</div>
                    <div class='value'>" . nl2br($message) . "</div>
                </div>
                
                <div class='footer'>
                    <p><strong>📅 Submitted:</strong> " . date('F j, Y \a\t g:i A') . "</p>
                    <p><strong>🌐 IP Address:</strong> " . $_SERVER['REMOTE_ADDR'] . "</p>
                    <p><em>You can reply directly to this email to respond to the sender.</em></p>
                </div>
            </div>
        </body>
        </html>";

        $mail->send();
        echo json_encode(['status' => 'success', 'message' => 'Thank you for contacting us! We will get back to you within 24 hours.']);
        
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Sorry, there was an error sending your message. Please try again or contact us directly.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>