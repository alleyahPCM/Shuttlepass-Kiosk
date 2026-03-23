<?php
require "DataBase.php";
$db = new DataBase();
if (isset($_POST['accID'])) {
    if ($db->dbConnect()) {
        echo $db->checkVerification($_POST['accID']);
    } else
        echo "Error: Database connection";
} else
    echo "All fields are required";
?>