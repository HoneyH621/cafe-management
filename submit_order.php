<?php
// Turn ON error reporting (for debugging)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ✅ DO NOT have any space or empty line before this tag

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set header for JSON response
header('Content-Type: application/json');

// Get the raw JSON POST input
$inputJSON = file_get_contents('php://input');
$orderItems = json_decode($inputJSON, true);

// Validate input
if (!$orderItems || !is_array($orderItems)) {
    echo json_encode(['success' => false, 'message' => 'Invalid JSON input']);
    exit;
}

// Database connection setup
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cafe";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Insert each order item into orders table
foreach ($orderItems as $item) {
    $name = $conn->real_escape_string($item['name']);
    $quantity = (int)$item['quantity'];
    $price = (float)$item['price'];
    $total = (float)$item['total'];

    $sql = "INSERT INTO orders (item_name, quantity, price, total) 
            VALUES ('$name', $quantity, $price, $total)";
    
    if (!$conn->query($sql)) {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to insert item: ' . $conn->error
        ]);
        $conn->close();
        exit;
    }
}

$conn->close();

// ✅ Return proper success JSON
echo json_encode(['success' => true, 'message' => 'Order saved successfully']);
?>