
<?php

require "DataBase.php";
$db = new DataBase();
if (isset($_POST['id'])) {
    if ($db->dbConnect()) {
        $test = $db->getProfile($_POST['id']);
        echo $test;
    } else
        echo "Error: Database connection";
} else
    echo "No accountID";

?>