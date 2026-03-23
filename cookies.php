<?php 
class AppCookies{

    public function is_logged_in(){
        if(!isset($_COOKIE))
    
        $value = $_COOKIE["user"];

        if(str_contains($value, "logged_in")){
            return true;
        }
        return false;
    }
}

?>