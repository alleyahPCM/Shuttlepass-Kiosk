<?php

require "DataBase.php";
$db = new DataBase();
if (isset($_POST['id'])) {
    if ($db->dbConnect()) {
        $test = $db->getBal($_POST['id']);
	echo number_format($test, 2);
    } else
        echo "Error: Database connection";
} else
    echo "No accountID";

?>