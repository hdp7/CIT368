<?php
    include "./clean.php";
    include "./validate.php";
    include "./encrypt.php";

    $e = new Encrypt();
    $iv_t_ct = $e->encrypt("Encrypt me");
    var_dump($iv_t_ct);
    
    $pt = $e->decrypt($iv_t_ct);
    

    session_start();

    // letters/numbers only 

    $username = trim($_POST["username"]);
    $password = $_POST("password");


    // echo $username . ":" . $password . "<br>"

    //HOME Brew Login
    if (strlen($username)> 0 && strlen($password) > 0){
        if(!is_username($username)){
            //not a valid username
            $failure = true;
        }else{

            include_once("db.php"); //path mattters

            $db = new Database();

            $is_valid_user = $db->login($username, $password);


            if($is_valid_user){
            
            //header("Location: backend.php"):
            //echo "success";
            $_SESSION["username"] = $username;
            $_SESSION["authenticated"] = true;

            header("location: backend.php")
            
            }else{
                $failure = true;
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

     <style>
        body{background-color: #222}
        *{color: #eee}
        input{color:#222;}
    </style>
</head>

<body>
   <?php if($failure) ?>
<h1>LOGIN</h1>
   <form action="login.php" method="POST">
    <input type="text" name="username">
    <input type="text" name="password">
    <input type="submit" value="submit">
</body>
</html>