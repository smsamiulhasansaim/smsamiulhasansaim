<?php
header('Content-Type: application/json');

// --- Simple .env Loader Function
function loadEnv($path) {
    if (!file_exists($path)) {
        return false;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') === false) continue;
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
            putenv(sprintf('%s=%s', $name, $value));
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

// Load the .env file
loadEnv(__DIR__ . '/.env');

// Load PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'src/PHPMailer.php';
require 'src/SMTP.php';
require 'src/Exception.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Honeypot spam trap — real users never fill this hidden field, bots do
        if (!empty($_POST['website'] ?? '')) {
            $response['success'] = true;
            $response['message'] = "Message sent successfully!";
            echo json_encode($response);
            exit;
        }

        // Get and sanitize form data
        $name    = htmlspecialchars(trim($_POST['name'] ?? ''));
        $email   = htmlspecialchars(trim($_POST['email'] ?? ''));
        $subject = htmlspecialchars(trim($_POST['subject'] ?? ''));
        $message = htmlspecialchars(trim($_POST['message'] ?? ''));
        $phone   = htmlspecialchars(trim($_POST['phone'] ?? ''));

        // Validate required fields
        if (empty($name) || empty($email) || empty($subject) || empty($message) || empty($phone)) {
            throw new Exception('All fields are required.');
        }

        // Basic length guard (prevents abuse / oversized SMS+email payloads)
        if (mb_strlen($message) > 3000) {
            throw new Exception('Message is too long. Please keep it under 3000 characters.');
        }

        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Please enter a valid email address.');
        }

        // Validate Bangladeshi phone number (11 digits starting with 01)
        if (!preg_match('/^01[3-9]\d{8}$/', $phone)) {
            throw new Exception('Please enter a valid Bangladeshi phone number.');
        }

        // --- All validation passed. Respond to the browser IMMEDIATELY,
        // then do the slow work (2 emails + 1 SMS call) in the background.
        // This is what was making the form feel slow — the browser was
        // waiting on the full email+SMS chain before it heard back at all.
        $response['success'] = true;
        $response['message'] = "Message sent successfully! Check your inbox & SMS shortly.";
        $payload = json_encode($response);

        if (function_exists('fastcgi_finish_request')) {
            // Best case: PHP-FPM (most modern cPanel/hPanel setups). Flushes the
            // response to the browser now and keeps running the script after.
            echo $payload;
            fastcgi_finish_request();
        } else {
            // Fallback for classic mod_php: tell the browser to close the
            // connection, disable the request-abort timeout, and flush manually.
            ignore_user_abort(true);
            set_time_limit(0);
            header('Content-Length: ' . strlen($payload));
            header('Connection: close');
            echo $payload;
            if (ob_get_level() > 0) {
                ob_end_flush();
            }
            flush();
        }

        // ---- Everything below runs AFTER the user already sees "success" ----

        // Step 1: Send Email Confirmation via SMTP
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host          = getenv('SMTP_HOST');
        $mail->SMTPAuth      = true;
        $mail->Username      = getenv('SMTP_USERNAME');
        $mail->Password      = getenv('SMTP_PASSWORD');
        $mail->SMTPSecure    = getenv('SMTP_SECURE');
        $mail->Port          = getenv('SMTP_PORT');
        $mail->CharSet       = 'UTF-8';
        $mail->SMTPKeepAlive = true; // reuse the SMTP connection for the 2nd send instead of reconnecting

        // Admin notification
        $mail->setFrom(getenv('SMTP_USERNAME'), 'Portfolio Contact Form');
        $mail->addAddress(getenv('SMTP_USERNAME'), 'Portfolio Admin');
        $mail->addReplyTo($email, $name);
        $mail->isHTML(true);
        $mail->Subject = "New Inquiry: " . $subject;
        $mail->Body    = "
            <h3>New Contact Form Submission</h3>
            <p><strong>Name:</strong> {$name}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Phone:</strong> {$phone}</p>
            <p><strong>Subject:</strong> {$subject}</p>
            <p><strong>Message:</strong><br>{$message}</p>
        ";

        try {
            $mail->send();
        } catch (Exception $e) {
            error_log('Admin notification email failed: ' . $e->getMessage());
        }

        // Client confirmation email (reuses the same open SMTP connection)
        try {
            $mail->clearAddresses();
            $mail->clearReplyTos();
            $mail->setFrom(getenv('SMTP_USERNAME'), 'S M Samiul Hasan');
            $mail->addAddress($email, $name);
            $mail->Subject = 'Thank you for contacting me!';

            $mail->Body = '<!DOCTYPE html>
            <html>
            <head>
                <style>
                    body { font-family: "Segoe UI", sans-serif; background-color: #0a0e17; color: #e0f4ff; margin: 0; padding: 0; }
                    .email-container { max-width: 600px; margin: 0 auto; padding: 20px; background-color: rgba(20, 25, 40, 0.98); border: 1px solid rgba(0, 255, 170, 0.2); }
                    .header { text-align: center; border-bottom: 1px solid rgba(0, 255, 170, 0.3); padding-bottom: 20px; }
                    .logo { color: #00ffaa; font-weight: bold; font-size: 1.5rem; }
                    h1 { color: #00ffaa; }
                    .content { padding: 20px 0; }
                    .highlight { color: #00ffaa; font-weight: bold; }
                    .message-box { background: rgba(0,0,0,0.3); padding: 15px; border-left: 3px solid #00aaff; margin: 20px 0; color: #c0d0e8; }
                    .button { background: #00aaff; color: #000; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block; margin-top: 20px; }
                </style>
            </head>
            <body>
                <div class="email-container">
                    <div class="header">
                        <div class="logo">samiul@portfolio:~$</div>
                        <h1>MESSAGE RECEIVED</h1>
                    </div>
                    <div class="content">
                        <p>Hello <span class="highlight">'.$name.'</span>,</p>
                        <p>Thank you for reaching out. I have received your message and will respond within 24-48 hours.</p>

                        <div class="message-box">
                            <strong>Your Message:</strong><br>
                            '.$message.'
                        </div>

                        <div style="text-align: center;">
                            <a href="https://samiul.jamibd.com" class="button">Visit Portfolio</a>
                        </div>
                    </div>
                </div>
            </body>
            </html>';

            $mail->AltBody = "Hello $name,\n\nThank you for contacting me. I will get back to you shortly.";

            $mail->send();
        } catch (Exception $e) {
            error_log('Confirmation email to client failed: ' . $e->getMessage());
        }

        $mail->smtpClose();

        // Step 2: Send SMS via API (using .env variables)
        $api_key  = getenv('SMS_API_KEY');
        $senderid = getenv('SMS_SENDER_ID');
        $url      = getenv('SMS_API_URL');

        $smsMessage = "Dear $name, I've received your message and will respond within 24-48 hours. Stay well. - S M Samiul Hasan";

        $data = [
            "api_key"  => $api_key,
            "type"     => "text",
            "number"   => $phone,
            "senderid" => $senderid,
            "message"  => $smsMessage
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, 8);
        $smsResponse = curl_exec($ch);
        $curlError = curl_error($ch);
        curl_close($ch);

        if (!$smsResponse) {
            error_log('SMS Gateway Error: ' . $curlError);
        }

        exit; // response was already sent above, nothing more to output

    } catch (Exception $e) {
        $response['message'] = "Error: " . $e->getMessage();
        echo json_encode($response);
        exit;
    }
} else {
    $response['message'] = 'Invalid request method.';
    echo json_encode($response);
}