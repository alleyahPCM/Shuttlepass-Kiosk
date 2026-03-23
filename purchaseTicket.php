<?php
require "DataBase.php";
$db = new DataBase();
if (isset($_POST['accnum']) && isset($_POST['tripID']) && isset($_POST['stop']) && isset($_POST['quantity']) && isset($_POST['price'])) {
    if ($db->dbConnect()) {
        $currBal = $db->getBal($_POST['accnum']);
	$compare = $currBal;

        if ($compare >= $_POST['price'] && $currBal != "Error") {
            if ($db->purchaseTicket($_POST['accnum'], $_POST['price'], $_POST['tripID'])) {
                if ($db->setTicket($_POST['accnum'], $_POST['tripID'], $_POST['stop'], $_POST['quantity'], $_POST['price'])) {
                    echo "Success";
                } else
                    echo "Active Trip Error!";
            } else
                echo "Paying Error!";
        } else
            echo "Balance Insufficient";
    } else
        echo "Error: Database connection";
} else
    echo "All fields are required";
?>