<?php

require "DataBase.php";
$db = new DataBase();
if (isset($_GET['accID']) && isset($_GET['password']) && isset($_GET['confirm_password']) ) {
    if ($db->dbConnect()) {
        $test = $db->forgotChangePass($_GET['accID'], $_GET['password'], $_GET['confirm_password']);
        echo $test;
    } else
        echo "Error: Database connection";
} else
    echo "Please fill in the required fields!";

?>