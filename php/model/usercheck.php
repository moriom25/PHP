<?php
if($_SERVER ["Request_Method"]=="POSt"){
    $email = $_POST['email'];
     $password = $_POST['password'];

    if($email=='moriommunni7@gmail.com'&& $password='987456321'){
        echo "login Successful";
        header("Location:../view/stddetails.php");
        exit();
    }
    else{
      echo("Login failed.Invalid credentials."); 
        header("Location:../view/login.php");
    }
        }else{
            echo "Access denied";
        }
    ?>