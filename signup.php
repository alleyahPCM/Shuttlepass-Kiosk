<?php
require "DataBase.php";
$db = new DataBase();
if (isset($_POST['accnum']) && isset($_POST['fname']) && isset($_POST['email']) && isset($_POST['lname']) && isset($_POST['pass'])) {
    if ($db->dbConnect()) {
        if ($db->checkEmail($_POST['email'])) {
            if ($db->signUp("Accounts", $_POST['accnum'], $_POST['fname'], $_POST['lname'], $_POST['email'], $_POST['pass'], $_POST['type'])) {
                echo "Sign Up Successful! Try Logging in";
            } else
                echo "Sign up Failed";
        } else
            echo "Email is Already Taken!";
    } else
        echo "Error: Database connection";
} else
    echo "All fields are required";
?>