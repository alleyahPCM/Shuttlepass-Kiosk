<?php
require "DataBase.php";
$db = new DataBase();
if (isset($_POST['email'])) {
    if ($db->dbConnect()) {
        if (!$db->checkEmail($_POST['email'])) {
            if ($db->forgotPass($_POST['email'])) {
                echo "Check Your Email to change your password";
            } else
                echo "Sending of of password change link Failed";
        } else
            echo "Invalid Email or Email does not exist!";
    } else
        echo "Error: Database connection";
} else
    echo "All fields are required";
?>s