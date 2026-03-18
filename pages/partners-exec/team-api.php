<?php
/**
 * Partners & Executives API Endpoint
 * Handles GET and POST operations for team data
 */

require_once '../../config/db.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? $_POST['action'] ?? null;

try {
    switch ($action) {
        // Executives
        case 'getExecutives':
            handleGetExecutives();
            break;
        case 'getExecutive':
            handleGetExecutive();
            break;
        case 'createExecutive':
            handleCreateExecutive();
            break;
        case 'updateExecutive':
            handleUpdateExecutive();
            break;
        case 'deleteExecutive':
            handleDeleteExecutive();
            break;

        // Partners
        case 'getPartners':
            handleGetPartners();
            break;
        case 'getPartner':
            handleGetPartner();
            break;
        case 'createPartner':
            handleCreatePartner();
            break;
        case 'updatePartner':
            handleUpdatePartner();
            break;
        case 'deletePartner':
            handleDeletePartner();
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}

// ========== EXECUTIVES HANDLERS ==========

function handleGetExecutives() {
    global $db;
    $stmt = $db->query('SELECT * FROM executives ORDER BY display_order ASC');
    $executives = $stmt->fetchAll();
    echo json_encode(['success' => true, 'executives' => $executives]);
}

function handleGetExecutive() {
    global $db;
    $id = $_GET['id'] ?? null;
    if (!$id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID required']);
        return;
    }
    $stmt = $db->prepare('SELECT * FROM executives WHERE id = ?');
    $stmt->execute([$id]);
    $executive = $stmt->fetch();
    echo json_encode(['success' => true, 'executive' => $executive]);
}

function handleCreateExecutive() {
    global $db;
    $data = $_POST;
    
    if (empty($data['name']) || empty($data['role'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Name and role are required']);
        return;
    }
    
    $stmt = $db->prepare('INSERT INTO executives (name, role, bio, photo_url, display_order) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([
        $data['name'],
        $data['role'],
        $data['bio'] ?? null,
        $data['photo_url'] ?? null,
        $data['display_order'] ?? 0
    ]);
    
    echo json_encode(['success' => true, 'message' => 'Executive added', 'id' => $db->lastInsertId()]);
}

function handleUpdateExecutive() {
    global $db;
    $data = $_POST;
    
    if (empty($data['id']) || empty($data['name']) || empty($data['role'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID, name and role are required']);
        return;
    }
    
    $stmt = $db->prepare('UPDATE executives SET name=?, role=?, bio=?, photo_url=?, display_order=? WHERE id=?');
    $stmt->execute([
        $data['name'],
        $data['role'],
        $data['bio'] ?? null,
        $data['photo_url'] ?? null,
        $data['display_order'] ?? 0,
        $data['id']
    ]);
    
    echo json_encode(['success' => true, 'message' => 'Executive updated']);
}

function handleDeleteExecutive() {
    global $db;
    $id = $_POST['id'] ?? null;
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID required']);
        return;
    }
    
    $stmt = $db->prepare('DELETE FROM executives WHERE id=?');
    $stmt->execute([$id]);
    
    echo json_encode(['success' => true, 'message' => 'Executive deleted']);
}

// ========== PARTNERS HANDLERS ==========

function handleGetPartners() {
    global $db;
    $stmt = $db->query('SELECT * FROM partners');
    $partners = $stmt->fetchAll();
    echo json_encode(['success' => true, 'partners' => $partners]);
}

function handleGetPartner() {
    global $db;
    $id = $_GET['id'] ?? null;
    if (!$id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID required']);
        return;
    }
    $stmt = $db->prepare('SELECT * FROM partners WHERE id = ?');
    $stmt->execute([$id]);
    $partner = $stmt->fetch();
    echo json_encode(['success' => true, 'partner' => $partner]);
}

function handleCreatePartner() {
    global $db;
    $data = $_POST;
    
    if (empty($data['name'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Partner name is required']);
        return;
    }
    
    $stmt = $db->prepare('INSERT INTO partners (name, logo_url, website_url, description) VALUES (?, ?, ?, ?)');
    $stmt->execute([
        $data['name'],
        $data['logo_url'] ?? null,
        $data['website_url'] ?? null,
        $data['description'] ?? null
    ]);
    
    echo json_encode(['success' => true, 'message' => 'Partner added', 'id' => $db->lastInsertId()]);
}

function handleUpdatePartner() {
    global $db;
    $data = $_POST;
    
    if (empty($data['id']) || empty($data['name'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID and name are required']);
        return;
    }
    
    $stmt = $db->prepare('UPDATE partners SET name=?, logo_url=?, website_url=?, description=? WHERE id=?');
    $stmt->execute([
        $data['name'],
        $data['logo_url'] ?? null,
        $data['website_url'] ?? null,
        $data['description'] ?? null,
        $data['id']
    ]);
    
    echo json_encode(['success' => true, 'message' => 'Partner updated']);
}

function handleDeletePartner() {
    global $db;
    $id = $_POST['id'] ?? null;
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID required']);
        return;
    }
    
    $stmt = $db->prepare('DELETE FROM partners WHERE id=?');
    $stmt->execute([$id]);
    
    echo json_encode(['success' => true, 'message' => 'Partner deleted']);
}
?>
