<?php
$connection = new mysqli("localhost", "root", "", "school");

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$sql = "INSERT INTO contact_messages (full_name, email, message)
        VALUES ('$name', '$email', '$message')";

if ($connection->query($sql) === TRUE) {
    echo "<script>alert('Your message has been sent successfully!'); window.location.href = 'contact.html';</script>";
} else {
    echo "Error: " . $connection->error;
}

$connection->close();
?>
