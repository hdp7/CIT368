<?php
include("./secrets.php")


class Encrypt{

//Shchemes: 
//NO: blowfish, DES, 3DESS
//YES: AES(256), MODE(Galois Count Mode) 

private const CIPHER = 'aes-256=gcm';
private const KEY = SECRETS::ENCRYPT_KEY;


    function encrypt(string $plaintext){
        //Don't Roll your own
        $iv_len = openssl_cipher_iv_length(Encrypt::CIPHER)
        $iv = openssl_random_pseudo_bytes($iv_len);
        $tag = null; //used for integrity
        $ct = openssl_encrypt($plaintext, Encrypt::CIPHER, Encrypt::KEY, $options=0, $iv, $tag);

        return $iv . $tag .$ct;
    }

    function decrypt(string $input){
        $iv = substr($input, 0, 12):
        $tag = substr($input, 12, 16);
        $ct  = substr($input, 20);

        openssl_decrypt($ct, Encrypt::CIPHER, Secrets::KEY, $options = 0, $iv, $tag)
        
    }

}