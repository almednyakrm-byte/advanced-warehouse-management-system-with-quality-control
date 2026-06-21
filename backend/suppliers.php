<?php

// Import database connection settings
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    http_response_code(403);
    echo json_encode(array('error' => 'Forbidden'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Validate input data
if (empty($input)) {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid request'));
    exit;
}

// Define database table name
$table_name = 'suppliers';

// Define PDO connection
$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);

// Define PDO Prepared Statements
function getSuppliers($pdo) {
    $stmt = $pdo->prepare('SELECT * FROM ' . $table_name);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getSupplier($pdo, $id) {
    $stmt = $pdo->prepare('SELECT * FROM ' . $table_name . ' WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function createSupplier($pdo, $data) {
    $stmt = $pdo->prepare('INSERT INTO ' . $table_name . ' (name, email, phone) VALUES (:name, :email, :phone)');
    $stmt->bindParam(':name', $data['name']);
    $stmt->bindParam(':email', $data['email']);
    $stmt->bindParam(':phone', $data['phone']);
    $stmt->execute();
    return $pdo->lastInsertId();
}

function updateSupplier($pdo, $id, $data) {
    $stmt = $pdo->prepare('UPDATE ' . $table_name . ' SET name = :name, email = :email, phone = :phone WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $data['name']);
    $stmt->bindParam(':email', $data['email']);
    $stmt->bindParam(':phone', $data['phone']);
    $stmt->execute();
}

function deleteSupplier($pdo, $id) {
    $stmt = $pdo->prepare('DELETE FROM ' . $table_name . ' WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
}

// Handle HTTP requests
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $suppliers = getSuppliers($pdo);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($suppliers);
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($input['id'])) {
        $supplier = getSupplier($pdo, $input['id']);
        if ($supplier) {
            updateSupplier($pdo, $input['id'], $input);
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(array('message' => 'Supplier updated successfully'));
        } else {
            http_response_code(404);
            echo json_encode(array('error' => 'Supplier not found'));
        }
    } else {
        $supplier_id = createSupplier($pdo, $input);
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('id' => $supplier_id));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    if (isset($input['id'])) {
        $supplier = getSupplier($pdo, $input['id']);
        if ($supplier) {
            updateSupplier($pdo, $input['id'], $input);
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(array('message' => 'Supplier updated successfully'));
        } else {
            http_response_code(404);
            echo json_encode(array('error' => 'Supplier not found'));
        }
    } else {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    if (isset($input['id'])) {
        $supplier = getSupplier($pdo, $input['id']);
        if ($supplier) {
            deleteSupplier($pdo, $input['id']);
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(array('message' => 'Supplier deleted successfully'));
        } else {
            http_response_code(404);
            echo json_encode(array('error' => 'Supplier not found'));
        }
    } else {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
    }
}

// Close PDO connection
$pdo = null;

?>