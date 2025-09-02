<?php
$dbname = "moriom";       // Database name
$dbuser = "root";         // Database username (default for XAMPP/WAMP)
$dbpassword = "";         // No password by default
$dbhost = "localhost";    // Server location

// Create connection to MySQL server (without specifying database yet)
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL to create database
$sql = "CREATE DATABASE $database";

if ($conn->query($sql) === TRUE) {
    echo "Database '$database' created successfully";
} else {
    echo "Error creating database: " . $conn->error;
}

// Close connection
$conn->close();

?>
