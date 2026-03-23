<?php 

//validation functions

function is_username($input){
    //a minimum/maximum, always consider ranges
    //triple operators check types
    return preg_match("/^[A-Za-z0-9]{8,64}$/i", $input) === 1;
}
function is_realname($input){
    //a minimum/maximum, always consider ranges
    //triple operators check types
    return preg_match("/^[A-Za-z0-9 .'-]{8,64}$/i", $input) === 1;
}

function is_street($input){
    //a minimum/maximum, always consider ranges
    //triple operators check types
    return preg_match("/^[A-Za-z0-9 .'-]{8,64}$/i", $input) === 1;
}
function is_ssn($input){
    //a minimum/maximum, always consider ranges
    //triple operators check types
    return preg_match("/^[0-9]{3}-[0-9]{2}-[0-9]{4}$/i", $input) === 1;
}