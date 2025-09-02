<?php
include("../db/config.php");
$id=$_GET['id'];
$sql="SELECT * FROM std_data WHERE std_id='$id'";
$result=mysqli_query($myconnect,$sql);
while($row=mysqli_fetch_array($result))
{
    $id=$row['std_id'];
    $name=$row['name'];
    $email=$row['email'];
    $password=$row['password'];
    
    }
echo '<form method="POST" action="../model/update.php">  
Id<br>
<input type="text" name="id" value="'.$id.'" readonly><br>
Name<br>
<input type="text" name="name" value="'.$name.'" ><br>
Email<br>
<input type="email" name="email" value="'.$email.'" ><br>
Password<br>
<input type="password" name="password" value="'.$password.'" ><br>
<input type="submit">
</form>';
?>