<?php
/**
 * API Endpoints for CRUD Operations
 * AccessOS - User Registry System
 */

require_once __DIR__ . '/config.php';

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Extract API action from URL
$action = isset($_GET['action']) ? $_GET['action'] : null;
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

try {
    switch ($action) {
        case 'getAll':
            getAll();
            break;
        case 'getById':
            if (!$id) throw new Exception('ID is required');
            getById($id);
            break;
        case 'create':
            if ($method !== 'POST') throw new Exception('POST method required');
            create();
            break;
        case 'update':
            if ($method !== 'POST') throw new Exception('POST method required');
            if (!$id) throw new Exception('ID is required');
            update($id);
            break;
        case 'delete':
            if ($method !== 'POST') throw new Exception('POST method required');
            if (!$id) throw new Exception('ID is required');
            delete($id);
            break;
        default:
            throw new Exception('Invalid action');
    }
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}

/**
 * GET ALL USERS
 * URL: api.php?action=getAll
 */
function getAll() {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM tbl_attendance ORDER BY created_at DESC');
    $stmt->execute();
    $users = $stmt->fetchAll();
    echo json_encode(['success' => true, 'data' => $users]);
}

/**
 * GET USER BY ID
 * URL: api.php?action=getById&id=1
 */
function getById($id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM tbl_attendance WHERE id = ?');
    $stmt->execute([$id]);
    $user = $stmt->fetch();
    
    if (!$user) {
        http_response_code(404);
        throw new Exception('User not found');
    }
    
    echo json_encode(['success' => true, 'data' => $user]);
}

/**
 * CREATE NEW USER
 * URL: api.php?action=create
 * POST Data: {rfid, name, department, status}
 */
function create() {
    global $pdo;
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validation
    if (!isset($input['name']) || empty(trim($input['name']))) {
        throw new Exception('Name is required');
    }
    
    $name = trim($input['name']);
    $rfid = isset($input['rfid']) && !empty(trim($input['rfid'])) ? trim($input['rfid']) : null;
    $department = isset($input['department']) && !empty(trim($input['department'])) ? trim($input['department']) : null;
    $status = isset($input['status']) ? $input['status'] : 'Active';
    
    // Validate status
    if (!in_array($status, ['Active', 'Inactive'])) {
        $status = 'Active';
    }
    
    // Check if RFID already exists (if provided)
    if ($rfid) {
        $check = $pdo->prepare('SELECT id FROM tbl_attendance WHERE rfid = ?');
        $check->execute([$rfid]);
        if ($check->fetch()) {
            throw new Exception('RFID code already exists');
        }
    }
    
    // Insert new user
    $stmt = $pdo->prepare(
        'INSERT INTO tbl_attendance (rfid, name, department, status) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$rfid, $name, $department, $status]);
    
    $newId = $pdo->lastInsertId();
    
    echo json_encode([
        'success' => true,
        'message' => 'User created successfully',
        'id' => (int)$newId
    ]);
}

/**
 * UPDATE USER
 * URL: api.php?action=update&id=1
 * POST Data: {rfid, name, department, status}
 */
function update($id) {
    global $pdo;
    
    // Check if user exists
    $check = $pdo->prepare('SELECT id FROM tbl_attendance WHERE id = ?');
    $check->execute([$id]);
    if (!$check->fetch()) {
        http_response_code(404);
        throw new Exception('User not found');
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validation
    if (!isset($input['name']) || empty(trim($input['name']))) {
        throw new Exception('Name is required');
    }
    
    $name = trim($input['name']);
    $rfid = isset($input['rfid']) && !empty(trim($input['rfid'])) ? trim($input['rfid']) : null;
    $department = isset($input['department']) && !empty(trim($input['department'])) ? trim($input['department']) : null;
    $status = isset($input['status']) ? $input['status'] : 'Active';
    
    // Validate status
    if (!in_array($status, ['Active', 'Inactive'])) {
        $status = 'Active';
    }
    
    // Check if RFID already exists (and it's not the same user's RFID)
    if ($rfid) {
        $check = $pdo->prepare('SELECT id FROM tbl_attendance WHERE rfid = ? AND id != ?');
        $check->execute([$rfid, $id]);
        if ($check->fetch()) {
            throw new Exception('RFID code already exists');
        }
    }
    
    // Update user
    $stmt = $pdo->prepare(
        'UPDATE tbl_attendance SET rfid = ?, name = ?, department = ?, status = ? WHERE id = ?'
    );
    $stmt->execute([$rfid, $name, $department, $status, $id]);
    
    echo json_encode([
        'success' => true,
        'message' => 'User updated successfully'
    ]);
}

/**
 * DELETE USER
 * URL: api.php?action=delete&id=1
 */
function delete($id) {
    global $pdo;
    
    // Check if user exists
    $check = $pdo->prepare('SELECT name FROM tbl_attendance WHERE id = ?');
    $check->execute([$id]);
    $user = $check->fetch();
    
    if (!$user) {
        http_response_code(404);
        throw new Exception('User not found');
    }
    
    // Delete user
    $stmt = $pdo->prepare('DELETE FROM tbl_attendance WHERE id = ?');
    $stmt->execute([$id]);
    
    echo json_encode([
        'success' => true,
        'message' => 'User deleted successfully'
    ]);
}
