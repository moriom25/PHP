<?php
$dbname="moriom";
$dbuser="root";
$dbpassword="";
$dbhost="localhost";
$myconnect=mysqli_connect($dbhost,$dbuser,$dbpassword,$dbname);
if($myconnect)
{
    //echo "Data base connected";
}
else {
   echo mysqli_connect_error();
}

?>