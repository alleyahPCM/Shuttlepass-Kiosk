<?php

require "DataBase.php";
$db = new DataBase();
if (isset($_POST['id']) && isset($_POST['limit'])) {
    if ($db->dbConnect()) {
        $test = $db->getTransaction($_POST['id'], $_POST['limit']);
        echo $test;
    } else
        echo "Error: Database connection";
} else
    echo "No accountID";

?>