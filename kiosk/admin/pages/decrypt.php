<?php

class decrypt
{

    private $plaintext;
    protected $key;

    public function __construct()
    {
        $this->plaintext = null;
        $this->key = "JasPer-JoShua-Rieze-AlleYah";
    }

    function decrypt($encrypted_message_base64)
    {
        // Decode the base64-encoded encrypted message into a binary string
        $encrypted_message = base64_decode($encrypted_message_base64);

        // Extract the IV from the encrypted message
        $ivlen = openssl_cipher_iv_length('aes-256-cbc');
        $iv = substr($encrypted_message, 0, $ivlen);

        // Extract the ciphertext from the encrypted message
        $ciphertext = substr($encrypted_message, $ivlen);

        // Decrypt the ciphertext using AES-256-CBC encryption
        $plaintext = openssl_decrypt($ciphertext, 'aes-256-cbc', $this->key, OPENSSL_RAW_DATA, $iv);

        // Return the decrypted plaintext
        return $plaintext;
    }

    function decryptEmail($encryptedEmail)
    {

        $decryptedEmail = openssl_decrypt(base64_decode($encryptedEmail), 'AES-256-CBC', "JasPer-JoShua-Rieze-AlleYah", OPENSSL_RAW_DATA, '6399831336550000');

        $len = strlen($decryptedEmail);
        $secondCharIndex = strrpos($decryptedEmail, $decryptedEmail[1]);
        $decryptedEmail = substr_replace($decryptedEmail, $decryptedEmail[1], $secondCharIndex, 1);

        return $decryptedEmail;
    }
}
?>