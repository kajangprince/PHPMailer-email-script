<?php

session_start();

if(isset($_POST['login'])){        
    
$password_key = "Alabastar08160$";
if($_POST['password']!=$password_key){
    die(header("location:./admin-login?loginFailed=true&reason=wrong_logincredentials=true"));
}else{
    $email_key = "support@holidaypermit.com";
if($_POST['email']!=$email_key){
    die(header("location:./admin-login?loginFailed=true&reason=wrong_logincredentials=true"));
}else{

    $_SESSION["email"] = $_POST["email"];
    header("location:admin-message-user");
    exit();

}
}
}

?>