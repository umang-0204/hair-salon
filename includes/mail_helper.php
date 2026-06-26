<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/phpmailer/Exception.php';
require_once __DIR__ . '/phpmailer/PHPMailer.php';
require_once __DIR__ . '/phpmailer/SMTP.php';
require_once __DIR__ . '/config.php';

function send_registration_notification($salon_data) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = MAIL_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = MAIL_USER;
        $mail->Password   = MAIL_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = MAIL_PORT;

        // Recipients
        $mail->setFrom(MAIL_USER, MAIL_FROM_NAME);
        $mail->addAddress(ADMIN_EMAIL, 'Super Admin');

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'New Salon Registration: ' . $salon_data['salon_name'];
        
        $body = "<h2>New Salon Registration Arrived</h2>";
        $body .= "<p>A new salon has requested registration on the platform.</p>";
        $body .= "<ul>";
        $body .= "<li><strong>Salon Name:</strong> " . htmlspecialchars($salon_data['salon_name']) . "</li>";
        $body .= "<li><strong>Owner Name:</strong> " . htmlspecialchars($salon_data['name']) . "</li>";
        $body .= "<li><strong>Email:</strong> " . htmlspecialchars($salon_data['email']) . "</li>";
        $body .= "<li><strong>Phone:</strong> " . htmlspecialchars($salon_data['phone']) . "</li>";
        $body .= "<li><strong>Address:</strong> " . htmlspecialchars($salon_data['address']) . ", " . htmlspecialchars($salon_data['city']) . ", " . htmlspecialchars($salon_data['state']) . "</li>";
        $body .= "</ul>";
        $body .= "<p>Please login to the admin dashboard to confirm or reject this registration.</p>";
        $body .= "<a href='" . BASE_URL . "/admin/login.php'>Login to Dashboard</a>";

        $mail->Body = $body;
        $mail->AltBody = strip_tags($body);

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email could not be sent. Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}
function send_status_update_email($salon_data) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = MAIL_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = MAIL_USER;
        $mail->Password   = MAIL_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = MAIL_PORT;

        // Recipients
        $mail->setFrom(MAIL_USER, MAIL_FROM_NAME);
        $mail->addAddress($salon_data['email'], $salon_data['owner_name']);

        // Content
        $mail->isHTML(true);
        $status = $salon_data['status'];
        $mail->Subject = 'Account Status Updated - ' . APP_NAME;
        
        $body = "<h2>Account Status Updated</h2>";
        $body .= "<p>Hi " . htmlspecialchars($salon_data['owner_name']) . ",</p>";
        
        if ($status === 'active') {
            $body .= "<p>Congratulations! Your salon, <strong>" . htmlspecialchars($salon_data['salon_name']) . "</strong>, has been approved and is now live on " . APP_NAME . ".</p>";
            if (!empty($salon_data['password'])) {
                $body .= "<div style='background: #f3f4f6; padding: 20px; border-radius: 12px; margin: 20px 0;'>";
                $body .= "<p style='margin: 0; font-weight: bold;'>Your Login Credentials:</p>";
                $body .= "<p style='margin: 10px 0 0 0;'><strong>Login ID (Email):</strong> " . htmlspecialchars($salon_data['email']) . "</p>";
                $body .= "<p style='margin: 5px 0 0 0;'><strong>Password:</strong> " . htmlspecialchars($salon_data['password']) . "</p>";
                $body .= "</div>";
                $body .= "<p>Please log in and change your password as soon as possible for security.</p>";
            }
            $body .= "<a href='" . BASE_URL . "/admin/login.php' style='display: inline-block; background: #000; color: #fff; padding: 12px 24px; border-radius: 8px; text-decoration: none; margin-top: 20px;'>Login to Dashboard</a>";
        } else if ($status === 'suspended') {
            $body .= "<p>We regret to inform you that your salon account, <strong>" . htmlspecialchars($salon_data['salon_name']) . "</strong>, has been suspended.</p>";
            $body .= "<p>If you believe this is a mistake or have any questions, please contact our support team.</p>";
        }

        $body .= "<p style='margin-top: 30px;'>Best regards,<br>" . APP_NAME . " Team</p>";

        $mail->Body = $body;
        $mail->AltBody = strip_tags($body);

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Status update email could not be sent. Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}

function send_new_booking_notification($data) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = MAIL_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = MAIL_USER;
        $mail->Password   = MAIL_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = MAIL_PORT;

        $mail->setFrom(MAIL_USER, MAIL_FROM_NAME);
        $mail->addAddress($data['owner_email'], $data['owner_name']);

        $mail->isHTML(true);
        $mail->Subject = 'New Booking Alert: ' . $data['salon_name'];
        
        $body = "<h2>You have a new booking!</h2>";
        $body .= "<p>A customer has just booked an appointment at " . htmlspecialchars($data['salon_name']) . ".</p>";
        $body .= "<ul>";
        $body .= "<li><strong>Customer:</strong> " . htmlspecialchars($data['customer_name']) . " (" . htmlspecialchars($data['customer_email']) . ")</li>";
        $body .= "<li><strong>Date:</strong> " . date("F j, Y", strtotime($data['booking_date'])) . "</li>";
        $body .= "<li><strong>Time:</strong> " . date("h:i A", strtotime($data['start_time'])) . " - " . date("h:i A", strtotime($data['end_time'])) . "</li>";
        $body .= "<li><strong>Duration:</strong> " . $data['total_duration'] . " mins</li>";
        $body .= "<li><strong>Price:</strong> ₹" . number_format($data['total_price'] / 100, 2) . "</li>";
        $body .= "</ul>";
        $body .= "<p>Please login to your dashboard to confirm or cancel this booking.</p>";

        $mail->Body = $body;
        $mail->AltBody = strip_tags($body);

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Booking notification could not be sent. Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}

function send_booking_status_notification($data) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = MAIL_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = MAIL_USER;
        $mail->Password   = MAIL_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = MAIL_PORT;

        $mail->setFrom(MAIL_USER, MAIL_FROM_NAME);
        $mail->addAddress($data['customer_email'], $data['customer_name']);

        $status = ucfirst($data['status']);
        $mail->isHTML(true);
        $mail->Subject = "Booking {$status} - " . $data['salon_name'];
        
        $body = "<h2>Your Booking is {$status}</h2>";
        $body .= "<p>Hi " . htmlspecialchars($data['customer_name']) . ",</p>";
        
        if ($data['status'] === 'confirmed') {
            $body .= "<p>Great news! Your booking at <strong>" . htmlspecialchars($data['salon_name']) . "</strong> has been confirmed.</p>";
        } else if ($data['status'] === 'cancelled') {
            $body .= "<p>We're sorry, but your booking at <strong>" . htmlspecialchars($data['salon_name']) . "</strong> has been cancelled.</p>";
        } else if ($data['status'] === 'completed') {
            $body .= "<p>Your appointment at <strong>" . htmlspecialchars($data['salon_name']) . "</strong> has been marked as completed. Thank you for visiting!</p>";
        }

        $body .= "<h3>Booking Details:</h3>";
        $body .= "<ul>";
        $body .= "<li><strong>Date:</strong> " . date("F j, Y", strtotime($data['booking_date'])) . "</li>";
        $body .= "<li><strong>Time:</strong> " . date("h:i A", strtotime($data['start_time'])) . "</li>";
        $body .= "</ul>";

        $mail->Body = $body;
        $mail->AltBody = strip_tags($body);

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Booking status notification could not be sent. Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}

