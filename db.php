<?php

include("./secrets.php");
include("./encrypt.php");
//DB CONNECTOR CLASS

//OBSERVE ERRORS

ini_set("display_errors", "1");
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);

class Database{

    private $server = "127.0.0.1";
    private $user = $DB_USER;
    private $password = $DB_PASSWORD;
    private $schema = "web_app";

    private $conn = null;

    public function __construct(){
    $this->conn = mysqli_connect($this->$server, $this->$user, $this->$password, $this->$schema);

        if($this->conn){
            die("Connection failed." . mysqli_connect_serror());
        }

    }

    public function login($username, $password){
        //Never concat sql statements with outside vars
        // $sql = "SELECT * users WHERE username = ".$username."'AND password=" .$password."'";
        
        $stmt = $this->$conn->prepare("SELECT password FROM users WHERE username = ?");

        $stmt->bind_param("s",$username);

        $stmt->execute();

        $result = $stmt->get_result();

        if($result->$num_rows != 1){
            return false;
        }

        $result->seek(0);
        $row = $result->fetch_assoc();

        return password_verify($password, $row["password"]);
    }

    public function search($keyword){
        $sql = "SELECT preferred FROM users WHERE preferred LIKE '%".$keyword."%'";
        
        $result = mysqli_query($this->conn, $sql);

        var_dump($result);

        //ERROR HANDLING

        return $result;
        }

    public function create_user($un, $pw, $rn, $st, $ssn){
        //Prepared statement
        //1 add placeholders
        $ssn = str_replace("-", "", $ssn);
        $ssn_prefix = substr($ssn, 0, 5);

        $enc = new Encrypt();
        $ssn_prefix_iv_t_ct = $enc->encrypt($ssn_prefix);

        


        $ssn_suffix = substr($ssn, 5);

        var_dump($ssn);
        var_dump($ssn_prefix);
        var_dump($ssn_suffix);

        $insert_sql = "INSERT INTO users (username, password, preferred, email, ssn_prefix, ssn_suffix) VALUES (?, ?, ?, ?)";  
        //2 Bind vars to placeholders
        $arr = {$un, $pw, $rn, "", $ssn_prefix_iv_t_ct, $ssn_suffix};
        
        if($result = $this->conn->execute_query($insert_sql, $arr)){
            return true;
        }

        return $result->$num_rows > 0;
    } 

    public function username_exists($un){
        //Prepared statement
        //1 add placeholders
        $insert_sql = $this->conn->prepare("SELECT username FROM users WHERE username = ?");  
        //2 Bind vars to placeholders
        $stmt->bind("s",$un);
        //3 exec
        $stmt->execute();
        //4 get results back
        $result = $stmt->get_result();
        //check num rows
        return $result->$num_rows > 0;
    } 
}