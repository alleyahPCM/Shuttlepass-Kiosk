<?php
require "DataBase.php";
$db = new DataBase();
if (isset($_POST['accnum']) && isset($_POST['tripCode']) && isset($_POST['cap']) && isset($_POST['deptime'])) {
    if ($db->dbConnect()) {
        $currBal = $db->getBal($_POST['accnum']);
        $compare = $currBal;
	$fee = number_format("100", 2);

        if ($compare >= $fee && $currBal != "Error") {
            if ($db->terminalFee($_POST['accnum'])) {
                if ($db->setActiveTrip($_POST['accnum'], $_POST['tripCode'], $_POST['deptime'], $_POST['cap'])) {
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