<?php

$connection = new mysqli("localhost", "root", "", "school");

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$name = $_POST['name'];
$year = $_POST['year'];
$occupation = $_POST['occupation'];
$email = $_POST['email'];

$sql = "INSERT INTO alumni_records (full_name, graduation_year, occupation, email)
        VALUES ('$name', '$year', '$occupation', '$email')";

if ($connection->query($sql) === TRUE) {
    echo "<script>alert('Alumni record saved successfully!'); window.location.href = 'alumni.html';</script>";
} else {
    echo "Error: " . $connection->error;
}

$connection->close();

?>
