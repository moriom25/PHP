<?php

$dbuser = "root";
$dbpassword = "";
$dbhost = "localhost";
$myconnect = mysqli_connect($dbhost, $dbuser, $dbpassword);
if (!$myconnect) {
    die("Connection failed: " . mysqli_connect_error());
}
$sql = "CREATE DATABASE IF NOT EXISTS std_data";
$result = mysqli_query($myconnect, $sql);

if ($result) {
    echo "Database 'std_data' created successfully.";
} else {
    echo "Database not created: " . mysqli_error($myconnect);
}
mysqli_close($myconnect);
?>
