<?php
/**
 * Email Validation Endpoint (AJAX)
 * Checks if email is already registered
 */

require_once '../../config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (empty($email)) {
        echo json_encode(['available' => false, 'message' => 'Email is required']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['available' => false, 'message' => 'Invalid email format']);
        exit;
    }

    try {
        $stmt = $db->prepare('SELECT id FROM members WHERE email = ?');
        $stmt->execute([$email]);
        $exists = $stmt->fetch() !== false;

        if ($exists) {
            echo json_encode(['available' => false, 'message' => 'Email already registered']);
        } else {
            echo json_encode(['available' => true, 'message' => 'Email is available']);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['available' => false, 'message' => 'Server error']);
    }
} else {
    http_response_code(405);
    echo json_encode(['available' => false, 'message' => 'Method not allowed']);
}
?>
