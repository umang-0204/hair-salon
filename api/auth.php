<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/mail_helper.php';

$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        $data = $_POST;
    }

    if ($action === 'register') {
        $name = $data['name'] ?? '';
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';
        $role = $data['role'] ?? 'customer';

        if ($role === 'salon_admin' && empty($password)) {
            $password = bin2hex(random_bytes(8)); // Generate random password for salon owners
        }

        if (empty($name) || empty($email) || empty($password)) {
            http_response_code(400);
            echo json_encode(['message' => 'All fields are required']);
            exit();
        }

        // Check if user exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            http_response_code(400);
            echo json_encode(['message' => 'Email already registered']);
            exit();
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $hashed_password, $role]);
            $user_id = $pdo->lastInsertId();

            if ($role === 'salon_admin') {
                $salon_name = $data['salon_name'] ?? $name . "'s Salon";
                $phone = $data['phone'] ?? '';
                $address = $data['address'] ?? '';
                $city = $data['city'] ?? '';
                $state = $data['state'] ?? '';
                $pincode = $data['pincode'] ?? '';
                $google_map_link = $data['google_map_link'] ?? '';
                $opening_time = !empty($data['opening_time']) ? $data['opening_time'] : null;
                $closing_time = !empty($data['closing_time']) ? $data['closing_time'] : null;

                $stmt = $pdo->prepare("INSERT INTO salons (owner_id, name, phone, address, city, state, pincode, google_map_link, opening_time, closing_time, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
                $stmt->execute([$user_id, $salon_name, $phone, $address, $city, $state, $pincode, $google_map_link, $opening_time, $closing_time]);

                // Send notification email
                send_registration_notification([
                    'salon_name' => $salon_name,
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'address' => $address,
                    'city' => $city,
                    'state' => $state
                ]);
            }
            
            $pdo->commit();

            if ($role !== 'salon_admin') {
                $_SESSION['roles'][$role] = [
                    'id' => $user_id,
                    'name' => $name,
                    'email' => $email,
                    'role' => $role
                ];
            }
            
            $message = $role === 'salon_admin' ? 'Your registration is successfully submitted. Our team will inform you via your registered email.' : 'Registration successful';
            $response_user = isset($_SESSION['roles'][$role]) ? $_SESSION['roles'][$role] : null;
            echo json_encode(['message' => $message, 'user' => $response_user]);
        } catch (Exception $e) {
            $pdo->rollBack();
            http_response_code(500);
            echo json_encode(['message' => 'Registration failed: ' . $e->getMessage()]);
        }
        exit();
    }

    if ($action === 'login') {
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';

        if (empty($email) || empty($password)) {
            http_response_code(400);
            echo json_encode(['message' => 'Email and password are required']);
            exit();
        }

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['roles'][$user['role']] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role']
            ];
            echo json_encode(['message' => 'Login successful', 'user' => $_SESSION['roles'][$user['role']]]);
        } else {
            http_response_code(401);
            echo json_encode(['message' => 'Invalid email or password']);
        }
        exit();
    }

    if ($action === 'change_password') {
        if (empty($_SESSION['roles'])) {
            http_response_code(401);
            echo json_encode(['message' => 'Unauthorized']);
            exit();
        }

        $role = $_POST['role'] ?? null;
        if (!$role || !isset($_SESSION['roles'][$role])) {
            http_response_code(400);
            echo json_encode(['message' => 'Invalid role session']);
            exit();
        }

        $user_id = $_SESSION['roles'][$role]['id'];
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';

        if (empty($current_password) || empty($new_password)) {
            http_response_code(400);
            echo json_encode(['message' => 'Please fill in all fields']);
            exit();
        }

        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();

        if ($user && password_verify($current_password, $user['password'])) {
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            if ($stmt->execute([$hashed, $user_id])) {
                echo json_encode(['message' => 'Password changed successfully']);
            } else {
                http_response_code(500);
                echo json_encode(['message' => 'Failed to update password']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Current password is incorrect']);
        }
        exit();
    }
}

if ($action === 'logout') {
    $role = $_GET['role'] ?? '';
    if ($role && isset($_SESSION['roles'][$role])) {
        unset($_SESSION['roles'][$role]);
        // If no roles are logged in anymore, destroy session completely
        if (empty($_SESSION['roles'])) {
            session_unset();
            session_destroy();
        }
    } else {
        session_unset();
        session_destroy();
    }
    header("Location: " . BASE_URL . "/admin/login.php");
    exit();
}

if ($action === 'me') {
    $current_role_user = $_SESSION['roles']['customer'] ?? $_SESSION['roles']['salon_admin'] ?? $_SESSION['roles']['super_admin'] ?? null;
    if ($current_role_user) {
        echo json_encode($current_role_user);
    } else {
        http_response_code(401);
        echo json_encode(['message' => 'Not authenticated']);
    }
    exit();
}
?>
