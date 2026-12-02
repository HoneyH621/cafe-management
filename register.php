<?php
// Database connection setup
$servername = "localhost";
$dbusername = "root";   // your MySQL username
$dbpassword = "";       // your MySQL password
$dbname = "cafe";   // your database name

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST data
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirmPassword'] ?? '';

// Basic validation
if (strlen($username) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
    die("Invalid input data. Please go back and fix your inputs.");
}
if ($password !== $confirmPassword) {
    die("Passwords do not match. Please go back and fix.");
}

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Prepare and execute SQL statement to prevent SQL Injection
$stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $email, $hashed_password);

if ($stmt->execute()) {
    echo "Registration successful! <a href='login.html'>Login here</a>.";
} else {
    if (strpos($conn->error, 'Duplicate') !== false) {
        echo "Username or email already exists. Please choose another.";
    } else {
        echo "Error: " . $conn->error;
    }
}

$stmt->close();
$conn->close();
?>
