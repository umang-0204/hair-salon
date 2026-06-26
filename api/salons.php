<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/mail_helper.php';

$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic auth check
    if (empty($_SESSION['roles'])) {
        http_response_code(401);
        echo json_encode(['message' => 'Not authenticated']);
        exit();
    }

    if ($action === 'save_salon') {
        if (!isset($_SESSION['roles']['salon_admin'])) {
            http_response_code(403);
            echo json_encode(['message' => 'Only salon owners can save salon details']);
            exit();
        }
        $name = $_POST['name'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $address = $_POST['address'] ?? '';
        $city = $_POST['city'] ?? '';
        $state = $_POST['state'] ?? '';
        $pincode = $_POST['pincode'] ?? '';
        $google_map_link = $_POST['google_map_link'] ?? '';
        $opening_time = !empty($_POST['opening_time']) ? $_POST['opening_time'] : null;
        $closing_time = !empty($_POST['closing_time']) ? $_POST['closing_time'] : null;
        $description = $_POST['description'] ?? '';
        $owner_id = $_SESSION['roles']['salon_admin']['id'];
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

        if (empty($name) || empty($address)) {
            http_response_code(400);
            echo json_encode(['message' => 'Name and Address are required']);
            exit();
        }

        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE salons SET name = ?, phone = ?, address = ?, city = ?, state = ?, pincode = ?, google_map_link = ?, opening_time = ?, closing_time = ?, description = ? WHERE id = ? AND owner_id = ?");
            $stmt->execute([$name, $phone, $address, $city, $state, $pincode, $google_map_link, $opening_time, $closing_time, $description, $id, $owner_id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO salons (name, phone, address, city, state, pincode, google_map_link, opening_time, closing_time, description, owner_id, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
            $stmt->execute([$name, $phone, $address, $city, $state, $pincode, $google_map_link, $opening_time, $closing_time, $description, $owner_id]);
        }
        echo json_encode(['message' => 'Salon saved successfully']);
        exit();
    }

    if ($action === 'add_service') {
        if (!isset($_SESSION['roles']['salon_admin'])) {
            http_response_code(403);
            exit();
        }
        $salon_id = (int)$_POST['salon_id'];
        $name = $_POST['name'] ?? '';
        $price = (int)($_POST['price'] * 100); // convert to cents
        $duration = (int)$_POST['duration'];

        $stmt = $pdo->prepare("INSERT INTO services (salon_id, name, price, duration_mins) VALUES (?, ?, ?, ?)");
        $stmt->execute([$salon_id, $name, $price, $duration]);
        echo json_encode(['message' => 'Service added successfully']);
        exit();
    }

    if ($action === 'upload_image') {
        if (!isset($_SESSION['roles']['salon_admin'])) {
            http_response_code(403);
            exit();
        }
        $salon_id = (int)$_POST['salon_id'];
        
        // Verify ownership
        $stmt = $pdo->prepare("SELECT id FROM salons WHERE id = ? AND owner_id = ?");
        $stmt->execute([$salon_id, $_SESSION['roles']['salon_admin']['id']]);
        if (!$stmt->fetch()) {
            http_response_code(403);
            echo json_encode(['message' => 'Unauthorized']);
            exit();
        }

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../uploads/salons/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (!in_array($file_extension, $allowed_exts)) {
                http_response_code(400);
                echo json_encode(['message' => 'Invalid file type. Allowed: jpg, jpeg, png, gif, webp']);
                exit();
            }

            $new_filename = uniqid('salon_' . $salon_id . '_') . '.' . $file_extension;
            $destination = $upload_dir . $new_filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                $image_path = 'uploads/salons/' . $new_filename;
                
                $stmt = $pdo->prepare("INSERT INTO salon_images (salon_id, image_path) VALUES (?, ?)");
                $stmt->execute([$salon_id, $image_path]);
                
                echo json_encode(['message' => 'Image uploaded successfully', 'path' => $image_path]);
            } else {
                http_response_code(500);
                echo json_encode(['message' => 'Failed to save uploaded file']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'No image uploaded or upload error occurred']);
        }
        exit();
    }

    if ($action === 'delete_image') {
        if (!isset($_SESSION['roles']['salon_admin'])) {
            http_response_code(403);
            exit();
        }
        $image_id = (int)$_POST['image_id'];
        
        $stmt = $pdo->prepare("SELECT si.image_path, si.salon_id 
                               FROM salon_images si 
                               JOIN salons s ON si.salon_id = s.id 
                               WHERE si.id = ? AND s.owner_id = ?");
        $stmt->execute([$image_id, $_SESSION['roles']['salon_admin']['id']]);
        $image = $stmt->fetch();
        
        if ($image) {
            $filepath = '../' . $image['image_path'];
            if (file_exists($filepath)) {
                unlink($filepath);
            }
            $stmt = $pdo->prepare("DELETE FROM salon_images WHERE id = ?");
            $stmt->execute([$image_id]);
            echo json_encode(['message' => 'Image deleted successfully']);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Image not found or unauthorized']);
        }
        exit();
    }

    // add_staff was removed
    if ($action === 'update_status') {
        $id = (int)$_POST['id'];
        $status = $_POST['status'] ?? '';
        
        if (!isset($_SESSION['roles']['super_admin'])) {
            http_response_code(403);
            echo json_encode(['message' => 'Unauthorized: Higher privileges required']);
            exit();
        }

        $stmt = $pdo->prepare("UPDATE salons SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);

        // Fetch salon and owner details for the email
        $stmt = $pdo->prepare("SELECT s.name as salon_name, u.name as owner_name, u.email, u.id as user_id 
                             FROM salons s 
                             JOIN users u ON s.owner_id = u.id 
                             WHERE s.id = ?");
        $stmt->execute([$id]);
        $salon_info = $stmt->fetch();

        if ($salon_info) {
            $generated_password = '';
            if ($status === 'active') {
                // Generate a random password for approval if desired, or keep existing if they set one
                // The user specifically asked to sent auto-generated password on approve
                $generated_password = bin2hex(random_bytes(4)); // 8 characters
                $hashed_password = password_hash($generated_password, PASSWORD_DEFAULT);
                
                $updateUser = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $updateUser->execute([$hashed_password, $salon_info['user_id']]);
            }

            send_status_update_email([
                'email' => $salon_info['email'],
                'owner_name' => $salon_info['owner_name'],
                'salon_name' => $salon_info['salon_name'],
                'status' => $status,
                'password' => $generated_password
            ]);
        }

        echo json_encode(['message' => 'Status updated and notification sent']);
        exit();
    }
}
?>
