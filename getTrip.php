<?php

require "DataBase.php";
$db = new DataBase();

	if ($db->dbConnect()) {
    		$test = $db->getTrip();
    		echo $test;
	} else
    		echo "Error: Database connection";
?>