<?php
$data = "datas";
$key = sodium_crypto_secretbox_keygen();

//echo $key;
$nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);

// Шифрование
$encrypted = sodium_crypto_secretbox($data, $nonce, $key);
$encrypted_package = base64_encode($nonce . $encrypted);

//echo "Зашифровано: " . $encrypted_package . "\n";

// Расшифровка
$decoded = base64_decode($encrypted_package);
$nonce_from_package = mb_substr($decoded, 0, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES,'8bit');
$ciphertext = mb_substr($decoded, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES,null,'8bit');
$plain= sodium_crypto_secretbox_open($ciphertext, $nonce_from_package, $key);
//echo $plain;
?>