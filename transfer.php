<?php
require "DataBase.php";
$db = new DataBase();
if (isset($_POST['accid']) && isset($_POST['amount']) && isset($_POST['recipient'])) {
    if ($db->dbConnect()) {
        $currBal = $db->getBal($_POST['accid']);
        $compare = $currBal;
        if (strpos($compare, ',')) {
            $currBal = str_replace(",", "", $compare);
        }
        if ($compare >= $_POST['amount'] && $currBal != "Error") {
            if ($_POST['recipient'] == "GCash" || $_POST['recipient'] == "Maya") {
                if ($db->cashout($_POST['accid'], $_POST['amount'], $_POST['recipient'])) {
                    echo "Success";
                } else
                    echo "Error";
            } else {
                $to = $db->getAccountDetails($_POST['recipient']);
                if ($to != "Error") {
                    if ($db->sendFund($_POST['accid'], $_POST['amount'], $to)) {
                        echo "Success";
                    } else echo "Error";
                } else {
                    echo "Email not found!";
                }
            }
        } else
            echo "Balance Insufficient";
    } else
        echo "Error: Database connection";
} else
    echo "All fields are required";
?>