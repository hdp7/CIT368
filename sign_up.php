<?php

//sign up form 

$username_error = false;
$password_error = false;
$name_error = false;
$street_error = false;
$ssn_error = false;
$success = false;

var_dump();

if(isset($_POST["username"]) && isset($_POST["password"])){

    $un = trim($_POST["username"]);
    $pw = password_hash($_POST["password"]);
    $rn = trim($_POST["real_name"]);
    $st = trim($_POST["street"]);
    $ssn = trim($_POST["ssn"]);

    if(!is_username($un)){
        $username_error = true;
    }
    if (!is_realname($rn)){
        $name_error = true;
    }
    if (!is_street($rn)){
        $street_error = true;
    }
    if (!is_ssn($rn)){
        $ssn_error = true;
    }

    if(!$username_error && !$name_error && !$street_error && !$ssn_error){

        include "./db.php";

        //Already a user?
        if($db->username_exists($un)){
            echo "user exists";
        }elseif($db->create_user($un, $pw, $rn, $st, $ssn)){
            
        }

        $db = new Database();
        $db->create_user($un, $pw, $rn, $st, $ssn)
    }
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
    <h1>Sign Up/Create Account</h1>
    <form action = "sign_up.php"method = "POST">
        username <br>
    <input type="text" name="username" id="username" value="<?php echo $_POST["username"]; ?>">
    <?php if($username_error): ?>
        <p styles="color:red;">ERROR</p>
    <?php endif;?>
        password <br>
    <input type="text" name="password">
    <?php if($password_error): ?>
        <p styles="color:red;">ERROR</p>
    <?php endif;?>
    <br>
    real name <br>
    <input type="text" name="real_name" value="<?php echo $_POST["real_name"]; ?>">
    <?php if($name_error): ?>
        <p styles="color:red;">ERROR</p>
    <?php endif;?>
    <br>
    street address<br>
    <input type="text" name ="street" value="<?php echo $_POST["street"]; ?>">
    <?php if($street_error): ?>
        <p styles="color:red;">ERROR</p>
    <?php endif;?>
    ssn <br>
    <input type="text" name="ssn" placeholder="XXX-XX-XXXX">

    <?php if($ssn_error): ?>
        <p styles="color:red;">ERROR</p>
    <?php endif;?>
    <br>
    
    <input type="submit" value="submit">
    </form>
</body>
</html>
