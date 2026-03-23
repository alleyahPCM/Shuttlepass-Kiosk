<?php
require "encrypt.php";
session_start();
$conn = mysqli_connect("localhost", "jamora", "sulpher45", "jamora");
$enc = new encrypt();

if (isset($_GET['email']) && isset($_GET['password'])) {
    if ($conn) {
	$email = $enc ->encryptEmail($_GET['email']);
        $sql = "SELECT a.email, a.accountID, s.password, a.deactivated, a.isVerified from Accounts a, Security s where a.email = '" . $email . "' AND s.accountID = a.accountID";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        if (mysqli_num_rows($result) != 0) {
            $dbusername = $row['email'];
            $dbpassword = $row['password'];
            if ($dbusername == $email && password_verify($_GET['password'], $dbpassword)) {
                $_SESSION['loggedIN'] = "true";
		echo "success";
            } else
                echo "Incorrect Password!";
        } else
            echo "No account found!";
    } else
        echo 'Database Connection Error';
} else
    echo 'Fill in Required Fields!';

?>