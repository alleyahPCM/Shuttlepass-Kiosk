<?php

require "DataBase.php";
$db = new DataBase();
if (isset($_POST['email'])) 
{
    if ($db->dbConnect()) {
        $test = $db->getAccountDetails($_POST['email']);
        echo $test;
    } else
        echo "Error: Database connection";
} else
    echo "No email";

?>