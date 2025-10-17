<?php
// Database credentials (use your RDS or local DB details)
$servername = "YOUR-RDS-ENDPOINT.amazonaws.com";
$username = "YOUR_DB_USERNAME";
$password = "YOUR_DB_PASSWORD";
$dbname = "YOUR_DATABASE_NAME";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get data from form
$name = $_POST['name'];
$email = $_POST['email'];
$comments = $_POST['comments'];

// Insert into database
$sql = "INSERT INTO contact_messages (name, email, comments) VALUES ('$name', '$email', '$comments')";

if ($conn->query($sql) === TRUE) {
  echo "<h2>Thank you for contacting us, $name!</h2>";
  echo "<p>We have received your message and will get back to you soon.</p>";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
