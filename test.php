<?php
require "encrypt.php";
$enc = new encrypt();

echo $enc->encrypt("Admin");
echo '<br>';
echo $enc->encrypt("Account");
echo '<br>';
echo $enc->encryptEmail("adminAccount@email.com");
echo '<br>';
echo password_hash("admin", PASSWORD_DEFAULT);
echo '<br>';



?>