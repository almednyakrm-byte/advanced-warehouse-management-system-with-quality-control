<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Check if input is empty
if (empty($input)) {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid request'));
    exit;
}

// Validate input data
if (!isset($input['id']) && !isset($input['name']) && !isset($input['quantity'])) {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid request'));
    exit;
}

// Sanitize input data
$input['name'] = trim($input['name']);
$input['quantity'] = (int)$input['quantity'];

// Connect to database
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// GET all inventory items
if (isset($_GET['action']) && $_GET['action'] == 'get_all') {
    $stmt = $db->prepare('SELECT * FROM inventory');
    $stmt->execute();
    $inventory = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($inventory);
    exit;
}

// GET single inventory item
if (isset($_GET['action']) && $_GET['action'] == 'get_one') {
    $stmt = $db->prepare('SELECT * FROM inventory WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->execute();
    $inventory = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($inventory) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($inventory);
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Inventory item not found'));
    }
    exit;
}

// POST create new inventory item
if (isset($_GET['action']) && $_GET['action'] == 'create') {
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    $stmt = $db->prepare('INSERT INTO inventory (name, quantity) VALUES (:name, :quantity)');
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':quantity', $input['quantity']);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Inventory item created successfully'));
    exit;
}

// PUT update existing inventory item
if (isset($_GET['action']) && $_GET['action'] == 'update') {
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    $stmt = $db->prepare('UPDATE inventory SET name = :name, quantity = :quantity WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':quantity', $input['quantity']);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Inventory item updated successfully'));
    exit;
}

// DELETE inventory item
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    $stmt = $db->prepare('DELETE FROM inventory WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Inventory item deleted successfully'));
    exit;
}

http_response_code(404);
echo json_encode(array('error' => 'Not found'));
exit;