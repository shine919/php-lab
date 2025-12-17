<?php
include 'config.php';
$key = base64_decode($_ENV['SECRET_KEY']);
function encode_data(string $data): string
{
    global $key;
    $salt = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
    $encrypted = sodium_crypto_secretbox($data, $salt, $key);
    $encrypted_package = base64_encode($salt . $encrypted);
    return $encrypted_package;
}
function decode_data(string $data):string{
    global $key;
    $decoded = base64_decode($data);
    $salt = mb_substr($decoded,0,SODIUM_CRYPTO_SECRETBOX_NONCEBYTES,'8bit');
    $coded_text = mb_substr($decoded,SODIUM_CRYPTO_SECRETBOX_NONCEBYTES,null,'8bit');
    $decrypted = sodium_crypto_secretbox_open($coded_text, $salt, $key);
    return $decrypted;
}

?>