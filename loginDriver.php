<?php
require "DataBase.php";
$db = new DataBase();
if (isset($_POST['email']) && isset($_POST['pass'])) {
    if ($db->dbConnect()) {
        if ($db->findEmailDriver($_POST['email'])) {
            $log = $db->logInDriver($_POST['email'], $_POST['pass']);
            if ($log != 0 && $log != -1 && $log != -2) {
                echo "Login Success;" . $log;
            } else if ($log == -1) {
                echo "Your account has been deactivated, please contact an administrator to activate your account";
            } else if ($log == -2) {
                echo "Your account is not verified, please check your email to verify your account";
            } else
                echo "Wrong Password! Try again!";
        } else
            echo "Email is not Registered, Register now!";
    } else
        echo "Error: Database connection";
} else
    echo "All fields are required";
?>