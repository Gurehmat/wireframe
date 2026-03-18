<?php
/**
 * Member Registration Endpoint
 * Handles form submission and inserts member into database
 */

require_once '../../config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $program = trim($_POST['program'] ?? '');
    $year = intval($_POST['year'] ?? 0);

    // Validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Name is required';
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required';
    }
    if (empty($program)) {
        $errors[] = 'Program is required';
    }
    if ($year < 1 || $year > 4) {
        $errors[] = 'Valid year is required';
    }

    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
        exit;
    }

    try {
        // Check if email already exists
        $stmt = $db->prepare('SELECT id FROM members WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            http_response_code(409);
            echo json_encode(['success' => false, 'message' => 'Email already registered']);
            exit;
        }

        // Insert member
        $stmt = $db->prepare('INSERT INTO members (name, email, program, year) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $email, $program, $year]);

        echo json_encode([
            'success' => true,
            'message' => 'Successfully registered! Welcome to MVCC.',
            'memberId' => $db->lastInsertId()
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>
