<?php
include("../db/config.php");

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

// Insert query for instructor
$insertsql = "INSERT INTO instructor_data (name, email, password) 
VALUES ('$name', '$email', '$password')";

$result = mysqli_query($myconnect, $insertsql);

if ($result) {
    // Redirect after successful insertion
    header("Location: ../view/instructor_signup.php");
} else {
    echo "Instructor data not inserted: " . mysqli_error($myconnect);
}
?>
