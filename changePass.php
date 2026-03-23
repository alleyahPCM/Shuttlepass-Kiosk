<?php

require "DataBase.php";
$db = new DataBase();
if (isset($_POST['id']) && isset($_POST['oldpass']) && isset($_POST['newpass']) ) {
    if ($db->dbConnect()) {
        $test = $db->changePass($_POST['id'], $_POST['oldpass'], $_POST['newpass']);
        echo $test;
    } else
        echo "Error: Database connection";
} else
    echo "No accountID";

?>