<?php
include("../db/config.php");
$id=$_GET['id'];
$sql="DELETE FROM std_info
WHERE std_id=$id ";
$result=mysqli_query($myconnect,$sql);
if($result)
{
    echo $id.'deleted';
}

?>