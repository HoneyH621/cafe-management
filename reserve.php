<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "cafe"; // change this to your actual DB name
$cfg['Servers'][$i]['port'] = '3307';

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$table_number = $_POST['table_number'];
$reservation_date = $_POST['reservation_date'];
$reservation_time = $_POST['reservation_time'];
$guests = $_POST['guests'];
$special_request = $_POST['special_request'];

// Insert into database
$sql = "INSERT INTO reservations (name, phone, email, table_number, reservation_date, reservation_time, guests, special_request)
VALUES ('$name', '$phone', '$email', '$table_number', '$reservation_date', '$reservation_time', '$guests', '$special_request')";

if ($conn->query($sql) === TRUE) {
  echo "Table reserved successfully!";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
