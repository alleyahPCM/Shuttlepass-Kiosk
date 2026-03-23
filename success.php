<?php
require "DataBase.php";
$db = new DataBase();
if (isset($_GET['accID']) && isset($_GET['amount'])) {
    if ($db->dbConnect()) {
        if ($db->cashIn($_GET['accID'], $_GET['amount'])) {
            header("Location: https://jamora.leon.svdphs.ph/complete.php");
	    die();
        } else
            echo "Error: Unexpected Error Found";

    } else
        echo "Error: Database connection";
} else
    echo "No Account ID or TOP UP amount found!";
?>