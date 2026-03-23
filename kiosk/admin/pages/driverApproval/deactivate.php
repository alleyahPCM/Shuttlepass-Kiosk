<?php
$conn = mysqli_connect("localhost", "jamora", "sulpher45", "jamora");

if (isset($_GET['accID'])) {
    if ($conn) {
        if (mysqli_query($conn, "UPDATE `DriverDetails` SET `isVerified`='0' WHERE accountID = '" . $_GET['accID'] . "'")) {
            echo "Account Deactivated";
        } else {
            echo "Error";
        }

    } else
        echo 'Database Connection Error';
} else
    echo 'Account ID not found!';

?>