<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "root";
$pass = "";
$db = "project"; // or whatever you named your database

// Connect to database
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = htmlspecialchars($_POST['name']);
$email = htmlspecialchars($_POST['email']);
$position = htmlspecialchars($_POST['position']);

// Insert into applications table
$sql = "INSERT INTO applications (name, email, position) VALUES ('$name', '$email', '$position')";

if ($conn->query($sql) === TRUE) {
  header("Location: thank_you.html");
  exit(); // important after redirection
} else {
  echo "Error: " . $conn->error;
}

$conn->close();
?>
