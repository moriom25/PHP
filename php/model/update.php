<?php
include("../db/config.php");
$id=$_POST['id'];
$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];
$sql="UPDATE std_data SET  name='$name',email='$email', password='$password' WHERE std_id='$id'";
$result=mysqli_query($myconnect,$sql);
if($result)
{
    header("location:../view/stddetails.php");
}

?>