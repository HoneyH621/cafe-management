<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cafe";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$user = $_POST['loginUsername'];
$pass = $_POST['loginPassword'];

// Check user
$sql = "SELECT * FROM users WHERE (username='$user' OR email='$user') AND password='$pass'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  echo "<script>alert('Login successful! Redirecting...');window.location.href='menu.html';</script>";
} else {
  echo "<script>alert('Invalid username or password!');window.location.href='login.html';</script>";
}

$conn->close();
?>
