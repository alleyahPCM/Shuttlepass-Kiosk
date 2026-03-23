<?php
require "DataBase.php";
$db = new DataBase();
if (isset($_GET['FMfcgzGsmhglzmvKksqvfjCvqzBPNnnK'])) {
    if ($db->dbConnect()) {
        if ($db->verifyAccount($_GET['FMfcgzGsmhglzmvKksqvfjCvqzBPNnnK'])) {
            echo "Success! You can close this page now!";
        } else
            echo "Error: Unexpected Error Found";
    } else
        echo "Error: Database connection";
} else
    echo "No Account ID or TOP UP amount found!";
?>