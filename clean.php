<?php

function sanitize($string){
    trim($string);
    //str_replace("$", '');  //Inefficient

    //WHITELIST:


    //BLACKLIST: using regex (possible performance hit)
    return trim(preg_replace("/{\t\n\r=\";:<>\$\/|}/i", "", $string));

    //BLACKLISTING: WORKS BUT IS NOT GREAT
    // $bad_chars = ["/","<","$", ">","\\", "&"];
    // $replace =["","","",""];
    // str_replace($bad_chars, $replace, $string);

}

?>