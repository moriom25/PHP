<?php

$dbname = "std_data";      
$dbuser = "root";         
$dbpassword = "";         
$dbhost = "localhost";    
$myconnect = mysqli_connect($dbhost, $dbuser, $dbpassword);
if (!$myconnect) {
    die("Connection failed: " . mysqli_connect_error());
}

if (mysqli_select_db($myconnect, $dbname)) {
    echo "Database '$dbname' selected successfully.";
} else {
    echo "Database not selected: " . mysqli_error($myconnect);
}

?>
