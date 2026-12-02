<?php
// save_order.php

// DB connection settings (adjust with your own)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cafe";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode(["error" => "Database connection failed"]));
}

// Read raw POST data (JSON)
$data = json_decode(file_get_contents('php://input'), true);
if (!$data || !isset($data['customer']) || !isset($data['orderItems'])) {
    http_response_code(400);
    die(json_encode(["error" => "Invalid input data"]));
}

$customer = $data['customer'];
$orderItems = $data['orderItems'];

// Prepare and bind statement to insert each item
$stmt = $conn->prepare("INSERT INTO orders (customer_name, phone, address, item_name, quantity, price, total) VALUES (?, ?, ?, ?, ?, ?, ?)");
if (!$stmt) {
    http_response_code(500);
    die(json_encode(["error" => "Prepare failed: " . $conn->error]));
}

$stmt->bind_param("ssssiid", $customer_name, $phone, $address, $item_name, $quantity, $price, $total);

$customer_name = $customer['name'];
$phone = $customer['phone'];
$address = $customer['address'];

// Insert each order item
foreach ($orderItems as $item) {
    $item_name = $item['name'];
    $quantity = intval($item['quantity']);
    $price = floatval($item['price']);
    $total = floatval($item['total']);
    
    if (!$stmt->execute()) {
        http_response_code(500);
        die(json_encode(["error" => "Insert failed: " . $stmt->error]));
    }
}

$stmt->close();
$conn->close();

echo json_encode(["success" => true, "message" => "Order saved successfully!"]);
?>
