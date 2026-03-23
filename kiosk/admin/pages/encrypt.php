<?php

class encrypt
{

    private $plaintext;
    protected $key;

    public function __construct()
    {
        $this->plaintext = null;
        $this->key = "JasPer-JoShua-Rieze-AlleYah";
    }


    function encrypt($plaintext)
    {
        $this->plaintext = $plaintext;

        // Generate a random IV (initialization vector)
        $ivlen = openssl_cipher_iv_length('aes-256-cbc');
        $iv = openssl_random_pseudo_bytes($ivlen);

        // Encrypt the plaintext using AES-256-CBC encryption
        $ciphertext = openssl_encrypt($this->plaintext, 'aes-256-cbc', $this->key, OPENSSL_RAW_DATA, $iv);

        // Combine the IV and ciphertext into a single string
        $encrypted_message = $iv . $ciphertext;

        // Encode the encrypted message as a base64 string
        $encrypted_message_base64 = base64_encode($encrypted_message);

        // Return the encrypted message (i.e., ciphertext + IV) as a string
        return $encrypted_message_base64;
    }

    function encryptEmail($plaintext)
    {
        $encryptedEmail = $plaintext;

        $encryptedEmail = openssl_encrypt($encryptedEmail, 'AES-256-CBC', $this->key, OPENSSL_RAW_DATA, '6399831336550000');
        $encryptedEmail = base64_encode($encryptedEmail);
        return $encryptedEmail;
    }

}
?>