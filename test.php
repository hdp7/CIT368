<?php

$server = "127.0.0.1";
$user = "root";
$password = "HermanD2004";
$schema = "web_app";

$conn = mysqli_connect($server, $user, $password, $schema);

if ($conn){
    die("Error Connecting");
}

echo "Connecting";



