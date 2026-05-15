<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $conn->real_escape_string($_POST['name']);
  $email = $conn->real_escape_string($_POST['email']);
  $subject = $conn->real_escape_string($_POST['destination']); // or use separate input
  $message = $conn->real_escape_string($_POST['message']);

  $sql = "INSERT INTO messages (name, email, subject, message) 
          VALUES ('$name', '$email', '$subject', '$message')";

  if ($conn->query($sql) === TRUE) {
    echo "Message sent!";
  } else {
    echo "Error: " . $conn->error;
  }
}
?>
