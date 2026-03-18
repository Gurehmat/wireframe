<?php
/**
 * Events API Endpoint
 * Handles GET (list), POST (create), PUT (update), DELETE operations
 */

require_once '../../config/db.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            handleGetEvents();
            break;
        case 'POST':
            handleCreateEvent();
            break;
        case 'PUT':
            handleUpdateEvent();
            break;
        case 'DELETE':
            handleDeleteEvent();
            break;
        default:
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}

/**
 * Get all events
 */
function handleGetEvents() {
    global $db;
    
    $stmt = $db->query('SELECT * FROM events ORDER BY date ASC');
    $events = $stmt->fetchAll();
    
    echo json_encode(['success' => true, 'events' => $events]);
}

/**
 * Create new event
 */
function handleCreateEvent() {
    global $db;
    
    $data = $_POST;
    
    $errors = [];
    if (empty($data['title'])) $errors[] = 'Title is required';
    if (empty($data['description'])) $errors[] = 'Description is required';
    if (empty($data['date'])) $errors[] = 'Date is required';
    
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
        return;
    }
    
    $stmt = $db->prepare('INSERT INTO events (title, description, date, location) VALUES (?, ?, ?, ?)');
    $stmt->execute([
        $data['title'],
        $data['description'],
        $data['date'],
        $data['location'] ?? null
    ]);
    
    echo json_encode(['success' => true, 'message' => 'Event created', 'eventId' => $db->lastInsertId()]);
}

/**
 * Update event
 */
function handleUpdateEvent() {
    global $db;
    
    parse_str(file_get_contents("php://input"), $data);
    
    $errors = [];
    if (empty($data['id'])) $errors[] = 'Event ID is required';
    if (empty($data['title'])) $errors[] = 'Title is required';
    if (empty($data['description'])) $errors[] = 'Description is required';
    
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
        return;
    }
    
    $stmt = $db->prepare('UPDATE events SET title=?, description=?, date=?, location=? WHERE id=?');
    $stmt->execute([
        $data['title'],
        $data['description'],
        $data['date'],
        $data['location'] ?? null,
        $data['id']
    ]);
    
    echo json_encode(['success' => true, 'message' => 'Event updated']);
}

/**
 * Delete event
 */
function handleDeleteEvent() {
    global $db;
    
    parse_str(file_get_contents("php://input"), $data);
    
    if (empty($data['id'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Event ID is required']);
        return;
    }
    
    $stmt = $db->prepare('DELETE FROM events WHERE id=?');
    $stmt->execute([$data['id']]);
    
    echo json_encode(['success' => true, 'message' => 'Event deleted']);
}
?>
