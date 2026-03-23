<?php
require "DataBase.php";
$db = new DataBase();
if (isset($_POST['accnum']) && isset($_POST['license']) && isset($_POST['buscode'])) {
    if ($db->dbConnect()) {
        if ($db->checkLicense($_POST['license'])) {
            if ($db->driverInfo($_POST['accnum'], $_POST['license'], $_POST['buscode'])) {
                echo "Please wait for approval, Thank you!";
            } else {
                echo "Bus Code already taken.";
            }
        } else
            echo "License ID is already taken! If the ID is yours, please wait for approval!";
    } else
        echo "Error: Database connection";
} else
    echo "All fields are required";
?>