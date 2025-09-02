<?php
include("../db/config.php");
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$insertsql = "INSERT INTO std_info(name, email, password) 
VALUES('$name', '$email', '$password')";
$result = mysqli_query($myconnect, $insertsql);

if ($result) {
    //echo "data inserted";
    header("location:../view/signup.php");
} else {
    echo "data not inserted";
}
?>
