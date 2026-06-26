<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/mail_helper.php';
$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_SESSION['roles'])) {
        http_response_code(401);
        echo json_encode(['message' => 'Please login to perform this action']);
        exit();
    }

    if ($action === 'create') {
        if (!isset($_SESSION['roles']['customer'])) {
            http_response_code(403);
            exit();
        }
        $salon_id = (int)($_POST['salon_id'] ?? 0);
        $service_ids = $_POST['service_ids'] ?? [];
        if (!is_array($service_ids)) $service_ids = [$service_ids];
        $customer_id = (int)$_SESSION['roles']['customer']['id'];
        $booking_date = $_POST['booking_date'] ?? '';
        $start_time = $_POST['start_time'] ?? '';

        if (!$salon_id || empty($service_ids) || !$booking_date || !$start_time) {
            http_response_code(400);
            echo json_encode(['message' => 'All fields are required']);
            exit();
        }

        // Calculate total duration and price
        $total_duration = 0;
        $total_price = 0;
        $valid_service_ids = [];
        foreach ($service_ids as $sid) {
            $stmt = $pdo->prepare("SELECT price, duration_mins FROM services WHERE id = ? AND salon_id = ?");
            $stmt->execute([$sid, $salon_id]);
            $service = $stmt->fetch();
            if ($service) {
                $total_duration += (int)$service['duration_mins'];
                $total_price += (int)$service['price'];
                $valid_service_ids[] = (int)$sid;
            }
        }

        if (empty($valid_service_ids)) {
            http_response_code(400);
            echo json_encode(['message' => 'Invalid services selected']);
            exit();
        }

        $end_time = date('H:i:s', strtotime($start_time) + ($total_duration * 60));

        // Overlap Check
        $stmt = $pdo->prepare("SELECT id FROM bookings WHERE salon_id = ? AND booking_date = ? AND status IN ('pending', 'confirmed') AND (start_time < ? AND end_time > ?)");
        $stmt->execute([$salon_id, $booking_date, $end_time, $start_time]);
        if ($stmt->fetch()) {
            http_response_code(409);
            echo json_encode(['message' => 'The selected slot overlaps with an existing booking']);
            exit();
        }

        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("INSERT INTO bookings (salon_id, customer_id, booking_date, start_time, end_time, total_duration, total_price, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
            $stmt->execute([$salon_id, $customer_id, $booking_date, $start_time, $end_time, $total_duration, $total_price]);
            $booking_id = $pdo->lastInsertId();

            $stmt_sv = $pdo->prepare("INSERT INTO booking_services (booking_id, service_id) VALUES (?, ?)");
            foreach ($valid_service_ids as $sid) {
                $stmt_sv->execute([$booking_id, $sid]);
            }
            $pdo->commit();

            // Send Email Notification to Salon Owner
            $stmt_mail = $pdo->prepare("SELECT s.name as salon_name, u.email as owner_email, u.name as owner_name, c.email as customer_email, c.name as customer_name 
                                        FROM salons s 
                                        JOIN users u ON s.owner_id = u.id 
                                        JOIN users c ON c.id = ? 
                                        WHERE s.id = ?");
            $stmt_mail->execute([$customer_id, $salon_id]);
            $mail_data = $stmt_mail->fetch();
            if ($mail_data) {
                $mail_data['booking_date'] = $booking_date;
                $mail_data['start_time'] = $start_time;
                $mail_data['end_time'] = $end_time;
                $mail_data['total_duration'] = $total_duration;
                $mail_data['total_price'] = $total_price;
                send_new_booking_notification($mail_data);
            }

            echo json_encode(['message' => 'Booking created successfully', 'id' => $booking_id]);
        } catch (Exception $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            http_response_code(500);
            echo json_encode(['message' => 'Booking failed: ' . $e->getMessage()]);
        }
        exit();
    }
    if ($action === 'update_status') {
        if (!isset($_SESSION['roles']['salon_admin']) && !isset($_SESSION['roles']['customer'])) {
            http_response_code(403);
            exit();
        }
        
        $id = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';
        
        if ($id && in_array($status, ['confirmed', 'cancelled', 'completed'])) {
            $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
            try {
                $stmt->execute([$status, $id]);
                
                // Send Email Notification to Customer
                $stmt_mail = $pdo->prepare("SELECT b.booking_date, b.start_time, b.status, s.name as salon_name, u.email as customer_email, u.name as customer_name 
                                            FROM bookings b 
                                            JOIN salons s ON b.salon_id = s.id 
                                            JOIN users u ON b.customer_id = u.id 
                                            WHERE b.id = ?");
                $stmt_mail->execute([$id]);
                $mail_data = $stmt_mail->fetch();
                if ($mail_data) {
                    send_booking_status_notification($mail_data);
                }

                echo json_encode(['message' => 'Status updated']);
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode(['message' => 'Failed to update']);
            }
        }
        exit();
    }
}

if ($action === 'get_slots') {
    $salon_id = (int)($_GET['salon_id'] ?? 0);
    $date = $_GET['date'] ?? '';
    $duration = (int)($_GET['duration'] ?? 0);

    if (!$salon_id || !$date || !$duration) {
        echo json_encode([]);
        exit();
    }

    $stmt = $pdo->prepare("SELECT opening_time, closing_time FROM salons WHERE id = ?");
    $stmt->execute([$salon_id]);
    $salon = $stmt->fetch();

    $open_time = !empty($salon['opening_time']) ? $salon['opening_time'] : '09:00:00';
    $close_time = !empty($salon['closing_time']) ? $salon['closing_time'] : '18:00:00';

    $stmt_b = $pdo->prepare("SELECT start_time, end_time FROM bookings WHERE salon_id = ? AND booking_date = ? AND status IN ('pending', 'confirmed')");
    $stmt_b->execute([$salon_id, $date]);
    $bookings = $stmt_b->fetchAll();

    $slots = [];
    $current = strtotime($date . ' ' . $open_time);
    $closing = strtotime($date . ' ' . $close_time);

    while ($current + ($duration * 60) <= $closing) {
        $slot_start_time = $current;
        $slot_end_time = $current + ($duration * 60);
        $conflict = false;

        foreach ($bookings as $b) {
            $b_start = strtotime($date . ' ' . $b['start_time']);
            $b_end = strtotime($date . ' ' . $b['end_time']);
            // Check for overlap: slot_start < b_end AND slot_end > b_start
            if ($slot_start_time < $b_end && $slot_end_time > $b_start) {
                $conflict = true;
                break;
            }
        }

        if (!$conflict) {
            $slots[] = [
                'start_time' => date('H:i:s', $current),
                'display' => date('h:i A', $current) . ' - ' . date('h:i A', $slot_end_time)
            ];
        }
        
        $current += $duration * 60; // Advance by the selected duration to prevent awkward intermediate slots
    }

    echo json_encode($slots);
    exit();
}

if ($action === 'list') {
    if (empty($_SESSION['roles'])) {
        http_response_code(401);
        exit();
    }
    
    $role = $_GET['role'] ?? null;
    if (!$role) {
        $role = isset($_SESSION['roles']['customer']) ? 'customer' : (isset($_SESSION['roles']['salon_admin']) ? 'salon_admin' : 'super_admin');
    }
    
    if ($role === 'customer' && isset($_SESSION['roles']['customer'])) {
        $stmt = $pdo->prepare("SELECT b.*, s.name as salon_name, 
                               (SELECT GROUP_CONCAT(ser.name SEPARATOR ', ') FROM booking_services bs JOIN services ser ON bs.service_id = ser.id WHERE bs.booking_id = b.id) as service_name 
                               FROM bookings b 
                               JOIN salons s ON b.salon_id = s.id 
                               WHERE b.customer_id = ? 
                               ORDER BY b.booking_date DESC, b.start_time DESC");
        $stmt->execute([$_SESSION['roles']['customer']['id']]);
        echo json_encode($stmt->fetchAll());
    } elseif ($role === 'salon_admin' && isset($_SESSION['roles']['salon_admin'])) {
        $stmt = $pdo->prepare("SELECT b.*, u.name as customer_name, 
                               (SELECT GROUP_CONCAT(ser.name SEPARATOR ', ') FROM booking_services bs JOIN services ser ON bs.service_id = ser.id WHERE bs.booking_id = b.id) as service_name 
                               FROM bookings b 
                               JOIN salons s ON b.salon_id = s.id 
                               JOIN users u ON b.customer_id = u.id 
                               WHERE s.owner_id = ? 
                               ORDER BY b.booking_date DESC, b.start_time DESC");
        $stmt->execute([$_SESSION['roles']['salon_admin']['id']]);
        echo json_encode($stmt->fetchAll());
    } elseif ($role === 'super_admin' && isset($_SESSION['roles']['super_admin'])) {
        $stmt = $pdo->prepare("SELECT b.*, s.name as salon_name, u.name as customer_name, 
                               (SELECT GROUP_CONCAT(ser.name SEPARATOR ', ') FROM booking_services bs JOIN services ser ON bs.service_id = ser.id WHERE bs.booking_id = b.id) as service_name 
                               FROM bookings b 
                               JOIN salons s ON b.salon_id = s.id 
                               JOIN users u ON b.customer_id = u.id 
                               ORDER BY b.booking_date DESC");
        $stmt->execute();
        echo json_encode($stmt->fetchAll());
    } else {
        http_response_code(403);
    }
    exit();
}
?>
