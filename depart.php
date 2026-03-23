<?php
require "DataBase.php";
$db = new DataBase();
if (isset($_GET['tripID'])) {
    if ($db->dbConnect()) {
        if ($db->depart($_GET['tripID'])) {
            header("Location: https://jamora.leon.svdphs.ph/complete.php");
	    die();
        } else
            echo "Error: Unexpected Error Found";

    } else
        echo "Error: Database connection";
} else
    echo "No Account ID or TOP UP amount found!";
?>