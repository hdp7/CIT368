<?php
session_start();
//Check for cookie
$cookies = new AppCookies();
// if($cookies->is_logged_in()){
//     header("location: login.php");
// }

if(isset($_SESSION["username"]) || !$_SESSION["authenticated"]){
    header($_SERVER["SERVER_PROTOCOL"] . "418 I'm a teapot!");
    die();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>
