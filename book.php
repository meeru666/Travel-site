<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $conn->real_escape_string($_POST['name']);
  $email = $conn->real_escape_string($_POST['email']);
  $destination = $conn->real_escape_string($_POST['destination']);
  $date = $_POST['date'];
  $message = $conn->real_escape_string($_POST['message']);

  $sql = "INSERT INTO bookings (name, email, destination, date, message)
          VALUES ('$name', '$email', '$destination', '$date', '$message')";

  if ($conn->query($sql) === TRUE) {
    echo "Booking successful!";
  } else {
    echo "Error: " . $conn->error;
  }
}
?>
