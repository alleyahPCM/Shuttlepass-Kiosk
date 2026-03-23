<?php
require "DataBaseConfig.php";
require "encrypt.php";
require "decrypt.php";
date_default_timezone_set('Asia/Manila');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

class DataBase
{
    public $connect;
    public $data;
    private $sql;
    protected $servername;
    protected $username;
    protected $password;
    protected $databasename;

    public function __construct()
    {
        $this->connect = null;
        $this->data = null;
        $this->sql = null;
        $dbc = new DataBaseConfig();
        $this->servername = $dbc->servername;
        $this->username = $dbc->username;
        $this->password = $dbc->password;
        $this->databasename = $dbc->databasename;
    }

    function dbConnect()
    {
        $this->connect = mysqli_connect($this->servername, $this->username, $this->password, $this->databasename);
        return $this->connect;
    }

    function prepareData($data)
    {
        return mysqli_real_escape_string($this->connect, stripslashes(htmlspecialchars($data)));
    }

    function sendMail($email, $subject, $body)
    {
        // $check = test_input($email);
        // if (!filter_var($check, FILTER_VALIDATE_EMAIL)) {
        //     return false;
        // }

        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'riezemaxia45@gmail.com';
        $mail->Password = 'xjaimgbsdqeqvreg';
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        $mail->setFrom('riezemaxia45@gmail.com', 'ShuttlePass');
        $mail->addAddress($email);
        $mail->isHTML(true);

        $mail->Subject = $subject;
        $mail->Body = $body;
        $mail->send();
        return true;
    }

    function checkEmail($email)
    {
        $enc = new encrypt();
        $email = $this->prepareData($email);
        $email = $enc->encryptEmail($email);
        $this->sql = "SELECT count(*) as total from Accounts WHERE email = '" . $email . "'";
        $result = mysqli_query($this->connect, $this->sql);
        $row = mysqli_fetch_assoc($result);
        if ($row['total'] != 0) {
            $chk = false;
        } else
            $chk = true;

        return $chk;
    }

    function getProfile($accID)
    {
        $dnc = new decrypt();
        $this->sql = "SELECT firstName, lastName, email from Accounts WHERE accountID = '" . $accID . "'";
        $result = mysqli_query($this->connect, $this->sql);
        $row = mysqli_fetch_assoc($result);
        if (mysqli_num_rows($result) == 0) {
            $chk = "null";
        } else
            $name = $dnc->decrypt($row['firstName']) . " " . $dnc->decrypt($row['lastName']);
        $email = $dnc->decryptEmail($row['email']);
        $chk = $name . ";" . $email;

        return $chk;
    }

    function checkLicense($license)
    {
        $enc = new encrypt();
        $license = $this->prepareData($license);
        $license = $enc->encryptEmail($license);
        $this->sql = "SELECT count(*) as total from DriverDetails WHERE licenseID = '" . $license . "'";
        $result = mysqli_query($this->connect, $this->sql);
        $row = mysqli_fetch_assoc($result);
        if ($row['total'] != 0) {
            $chk = false;
        } else
            $chk = true;

        return $chk;
    }

    function checkVerification($accID)
    {
        $enc = new encrypt();
        $accID = $this->prepareData($accID);
        $this->sql = "SELECT count(*) as total, isVerified from DriverDetails WHERE accountID = '" . $accID . "'";
        $result = mysqli_query($this->connect, $this->sql);
        $row = mysqli_fetch_assoc($result);
        if ($row['total'] == 0) {
            $chk = "no record";
        } else {
            if ($row['isVerified'] == 0) {
                $chk = "not verified";
            } else {
                $chk = "goods";
            }
        }

        if ($chk == "goods") {
            $this->sql = "SELECT count(*) as Total FROM `TripHistory` WHERE accountID = '" . $accID . "' AND status = 'Available' ORDER BY timestamp DESC LIMIT 1";
            $result = mysqli_query($this->connect, $this->sql);
            $row = mysqli_fetch_assoc($result);
            if ($row['Total'] != 0) {
                $chk = "activeTrip";
            }
        }

        return $chk;
    }


    function findEmail($email)
    {
        $enc = new encrypt();
        $email = $this->prepareData($email);
        $email = $enc->encryptEmail($email);
        $this->sql = "SELECT count(*) as total from Accounts WHERE email = '" . $email . "'";
        $result = mysqli_query($this->connect, $this->sql);
        $row = mysqli_fetch_assoc($result);
        if ($row['total'] != 0) {
            $chk = true;
        } else
            $chk = false;

        return $chk;
    }

    function findEmailDriver($email)
    {
        $enc = new encrypt();
        $email = $this->prepareData($email);
        $email = $enc->encryptEmail($email);
        $this->sql = "SELECT count(*) as total from Accounts WHERE email = '" . $email . "' AND accountType = 'Driver'";
        $result = mysqli_query($this->connect, $this->sql);
        $row = mysqli_fetch_assoc($result);
        if ($row['total'] != 0) {
            $chk = true;
        } else
            $chk = false;

        return $chk;
    }


    function logIn($email, $password)
    {
        $enc = new encrypt();
        $email = $this->prepareData($email);
        $email = $enc->encryptEmail($email);
        $password = $this->prepareData($password);
        $this->sql = "select a.email, a.accountID, s.password, a.deactivated, a.isVerified from Accounts a, Security s where a.email = '" . $email . "' AND s.accountID = a.accountID";
        $result = mysqli_query($this->connect, $this->sql);
        $row = mysqli_fetch_assoc($result);
        if (mysqli_num_rows($result) != 0) {
            $dbusername = $row['email'];
            $dbpassword = $row['password'];
            if ($row['deactivated'] == 0) {
                if ($row['isVerified'] == 1) {
                    if ($dbusername == $email && password_verify($password, $dbpassword)) {
                        $login = $row['accountID'];
                    } else
                        $login = "0";
                } else {
                    $login = "-2";
                }
            } else {
                $login = "-1";
            }
        } else
            $login = "0";

        return $login;
    }

    function logInDriver($email, $password)
    {
        $enc = new encrypt();
        $email = $this->prepareData($email);
        $email = $enc->encryptEmail($email);
        $password = $this->prepareData($password);
        $this->sql = "select a.email, a.accountID, a.accountType, s.password, a.deactivated, a.isVerified from Accounts a, Security s where a.email = '" . $email . "' AND a.accountType = 'Driver' AND s.accountID = a.accountID";
        $result = mysqli_query($this->connect, $this->sql);
        $row = mysqli_fetch_assoc($result);
        if (mysqli_num_rows($result) != 0) {
            $dbusername = $row['email'];
            $dbpassword = $row['password'];
            if ($row['deactivated'] == 0) {
                if ($row['isVerified'] == 1) {
                    if ($dbusername == $email && password_verify($password, $dbpassword)) {
                        $login = $row['accountID'];
                    } else
                        $login = "0";
                } else {
                    $login = "-2";
                }
            } else {
                $login = "-1";
            }
        } else
            $login = "empty";

        return $login;
    }

    function driverInfo($accID, $license, $buscode)
    {
        $enc = new encrypt();
        $license = $this->prepareData($license);
        $license = $enc->encryptEmail($license);
        $buscode = $this->prepareData($buscode);

        $this->sql = "INSERT INTO DriverDetails (accountID, licenseID, busCode) VALUES ('" . $accID . "','" . $license . "','" . $buscode . "')";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        }

        return true;
    }

    function signUp($table, $accNum, $fname, $lname, $email, $password, $type)
    {
        $plainEmail = $email;

        $enc = new encrypt();
        $accNum = $this->prepareData($accNum);
        $fname = $this->prepareData($fname);
        $fname = $enc->encrypt($fname);
        $lname = $this->prepareData($lname);
        $lname = $enc->encrypt($lname);
        $email = $this->prepareData($email);
        $email = $enc->encryptEmail($email);
        $password = $this->prepareData($password);
        $password = password_hash($password, PASSWORD_DEFAULT);
        $this->sql = "INSERT INTO " . $table . " (accountID, firstName, lastName, email, accountType) VALUES ('" . $accNum . "','" . $fname . "','" . $lname . "','" . $email . "','" . $type . "')";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        }

        $this->sql = "INSERT INTO Security (accountID, password) VALUES ('" . $accNum . "','" . $password . "')";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        }

        $bal = "0.00";
        $bal = $this->prepareData($bal);
        $bal = $enc->encrypt($bal);
        $uid = uniqid();
        $this->sql = "INSERT INTO Wallet (walletID, accountID, balance) VALUES ('" . $uid . "','" . $accNum . "','" . $bal . "')";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        }

        return $this->sendMail($plainEmail, "Account Verification", "Click this link to activate your account: https://jamora.leon.svdphs.ph/accountVerification.php?FMfcgzGsmhglzmvKksqvfjCvqzBPNnnK=".$accNum);
    }

    function verifyAccount($accID)
    {
        $this->sql = "UPDATE Accounts SET `isVerified` = 1 WHERE `accountID` = '" . $accID . "'";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        }
        return true;
    }

    function forgotPass($email)
    {
        $decEmail = $email;
        $enc = new encrypt();
        $email = $this->prepareData($email);
        $email = $enc->encryptEmail($email);
        $this->sql = "SELECT * from Accounts WHERE email = '" . $email . "'";
        $result = mysqli_query($this->connect, $this->sql);
        $row = mysqli_fetch_assoc($result);
        $accNum = $row['accountID'];
        if($accNum != null){
        return $this->sendMail($decEmail, "Password Change", "Click this link to change your password: https://jamora.leon.svdphs.ph/ChangePassword.php?FMfcgzGsmhglzmvKksqvfjCvqzBPNnnK=".$accNum);
        } else {
            return false;
        }   
    }

    function forgotChangePass($accid, $pass, $confirm_pass)
    {
        $succ = false;
        $this->sql = "SELECT * from Security WHERE accountID = '" . $accid . "'";
        $result = mysqli_query($this->connect, $this->sql);
        $row = mysqli_fetch_assoc($result);
        if ($pass == $confirm_pass) {
            $confirm_pass = password_hash($pass, PASSWORD_DEFAULT);
            $succ = true;
        } else {
            return "Password does not Match!";
        }

        if ($succ) {
            $this->sql = "UPDATE Security SET `password` = '" . $confirm_pass . "' WHERE `accountID` = '" . $accid . "'";
            if (!mysqli_query($this->connect, $this->sql)) {
                return "error";
            }
        }

        return "Password Change Success!";

    }

    function changePass($accid, $oldpass, $newpass)
    {
        $succ = false;
        $this->sql = "SELECT * from Security WHERE accountID = '" . $accid . "'";
        $result = mysqli_query($this->connect, $this->sql);
        $row = mysqli_fetch_assoc($result);
        if (password_verify($oldpass, $row["password"])) {
            $newpass = password_hash($newpass, PASSWORD_DEFAULT);
            $succ = true;
        } else {
            return "oldpassERR";
        }

        if ($succ) {
            $this->sql = "UPDATE Security SET `password` = '" . $newpass . "' WHERE `accountID` = '" . $accid . "'";
            if (!mysqli_query($this->connect, $this->sql)) {
                return "error";
            }
        }

        return "changeSUCC";

    }

    function getAccountDetails($email)
    {
        $enc = new encrypt();
        $email = $this->prepareData($email);
        $email = $enc->encryptEmail($email);
        $this->sql = "SELECT accountID from Accounts WHERE email = '" . $email . "'";
        $result = mysqli_query($this->connect, $this->sql);
        if ($row = mysqli_fetch_assoc($result)) {
            $retval = $row['accountID'];
        } else {
            $retval = "Error";
        }

        return $retval;
    }

    function deactivateAcc($id)
    {
        $dnc = new decrypt();
        $accID = $this->prepareData($id);
        $this->sql = "UPDATE `Accounts` SET `deactivated`='1' WHERE accountID = '" .$accID. "'";
        $result = mysqli_query($this->connect, $this->sql);
        if ($row = mysqli_fetch_assoc($result))
        {
            $retval = "Account Deactivated";
        } else {
            $retval = "Error";
        }
        return $retval;
    }

    function getBal($accID)
    {
        $dnc = new decrypt();
        $accID = $this->prepareData($accID);
        $this->sql = "SELECT balance from Wallet WHERE accountID = '" . $accID . "'";
        $result = mysqli_query($this->connect, $this->sql);
        if ($row = mysqli_fetch_assoc($result)) {
            $bal = $dnc->decrypt($row['balance']);
	    if (strpos($bal , ',')) {
                $bal = str_replace(",", "", $bal);
            }
        } else {
            $bal = "Error";
        }

        return $bal;

    }

    function getBusCode($accID)
    {
        $accID = $this->prepareData($accID);
        $this->sql = "SELECT busCode from DriverDetails WHERE accountID = '" . $accID . "'";
        $result = mysqli_query($this->connect, $this->sql);
        if ($row = mysqli_fetch_assoc($result)) {
            $bus = $row['busCode'];
        } else {
            $bus = "Error";
        }

        return $bus;

    }



    function getTransaction($accID, $limit)
    {
        $dnc = new decrypt();
        $accID = $this->prepareData($accID);

        if ($limit == "none") {
            $this->sql = "SELECT * FROM `Transactions` WHERE accountID = '" . $accID . "' ORDER BY date DESC";
        } else {
            $limit = number_format($limit);
            $this->sql = "SELECT * FROM `Transactions` WHERE accountID = '" . $accID . "' ORDER BY date DESC LIMIT " . $limit;
        }

        $result = mysqli_query($this->connect, $this->sql);

        if (mysqli_num_rows($result) != 0) {
            $retval = '[';

            while ($row = mysqli_fetch_assoc($result)) {
                $retval = $retval . '{"transactionID": "' . $row['transactionID'] . '", "referenceNum": "' . $row['referenceNum'] . '", "transactionType": "' . $row['transactionType'] . '", "description": "' . $row['description'] . '", "date": "' . date("F j, Y, g:i a", strtotime($row['date'])) . '", "amount": "' . $dnc->decrypt($row['amount']) . '"},';
            }
            $retval = rtrim($retval, ",");
            $retval = $retval . ']';
        } else {
            $retval = "No Results";
        }

        return $retval;

    }

    function getTicket($accID, $limit)
    {
        $dnc = new decrypt();
        $accID = $this->prepareData($accID);

        if ($limit == "none") {
            $this->sql = "SELECT * FROM `Tickets` WHERE accountID = '" . $accID . "' ORDER BY dateOfPurchase DESC";
        } else {
            $limit = number_format($limit);
            $this->sql = "SELECT * FROM `Tickets` WHERE accountID = '" . $accID . "' ORDER BY dateOfPurchase DESC LIMIT " . $limit;
        }

     
        $result = mysqli_query($this->connect, $this->sql);

        if (mysqli_num_rows($result) != 0) {
            $retval = '[';

            while ($row = mysqli_fetch_assoc($result)) {
                $retval = $retval . '{"ticketID": "' . $row['ticketID'] . '", "stop": "' . $row['stop'] . '", "dateOfPurchase": "' . date("F j, Y, g:i a", strtotime($row['dateOfPurchase'])) . '", "quantity": "' . $row['quantity'] . '", "status": "' . $row['status'] . '"},';
            }
            $retval = rtrim($retval, ",");
            $retval = $retval . ']';
        } else {
            $retval = "No Results";
        }

        return $retval;

    }

    function getTrip()
    {
        $this->sql = "SELECT * FROM `Destinations` WHERE isActive = '1'";
        $result = mysqli_query($this->connect, $this->sql);
        if (mysqli_num_rows($result) != 0) {
            $retval = '[';

            while ($row = mysqli_fetch_assoc($result)) {
                $retval = $retval . '{"tripCode": "' . $row['tripCode'] . '", "origin": "' . $row['origin'] . '", "destination": "' . $row['destination'] . '", "via": "' . $row['via'] . '"},';
            }
            $retval = rtrim($retval, ",");
            $retval = $retval . ']';
        } else {
            $retval = "No Results";
        }

        return $retval;

    }


    function getTripHistory($accID, $limit)
    {
        $dnc = new decrypt();
        $accID = $this->prepareData($accID);

        if ($limit == "none") {
            $this->sql = "SELECT * FROM TripHistory t, Destinations d WHERE accountID = '" . $accID . "' AND t.tripCode = d.tripCode ORDER BY t.timestamp DESC";
        } else {
            $limit = number_format($limit);
            $this->sql = "SELECT * FROM TripHistory t, Destinations d WHERE accountID = '" . $accID . "' AND t.tripCode = d.tripCode ORDER BY t.timestamp DESC LIMIT " . $limit;
        }

        $result = mysqli_query($this->connect, $this->sql);
        if (mysqli_num_rows($result) != 0) {
            $retval = '[';

            while ($row = mysqli_fetch_assoc($result)) {
                $retval = $retval . '{"tripID": "' . $row['tripID'] . '", "origin": "' . $row['origin'] . '", "destination": "' . $row['destination'] . '", "via": "' . $row['via'] . '", "timestamp": "' . date("F j, Y, g:i a", strtotime($row['timestamp'])) . '", "departureTime": "' . $row['departureTime'] . '"},';
            }
            $retval = rtrim($retval, ",");
            $retval = $retval . ']';
        } else {
            $retval = "No Results";
        }

        return $retval;

    }

    function getDriverID($tripID)
    {
        $this->sql = "SELECT accountID FROM TripHistory WHERE tripID = '" . $tripID . "'";
        $result = mysqli_query($this->connect, $this->sql);
        $row = mysqli_fetch_assoc($result);
        $retval = $row["accountID"];

        return $retval;

    }

    function cashIn($accID, $amount)
    {
        $enc = new encrypt();
        $added = $amount;

        $add = floatval($amount);
        $bal = $this->getBal($accID);
        if ($bal == "Error") {
            return false;
        }
        $bal = floatval($bal);

        $amount = (float) $bal + $add;
        $amount = number_format((float) $amount, 2);
        $amount = $this->prepareData($amount);
        $transamount = $this->prepareData('+ ' . $added);
        $transamount = $enc->encrypt($transamount);
        $amount = $enc->encrypt($amount);

        $uuid = uniqid('', true);
        $uuid_str = str_replace('.', '', $uuid);
        $uid = substr($uuid_str, 0, 20);

        $ref = 'SPCI-' . date('YmdHis') . mt_rand(1000, 9999);

        $this->sql = "UPDATE Wallet SET Balance = '" . $amount . "' WHERE accountID = '" . $accID . "'";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        }

        $this->sql = "INSERT INTO Transactions (transactionID, accountID, referenceNum, transactionType, description, amount) VALUES ('" . $uid . "','" . $accID . "','" . $ref . "','Cash In','Cashed In via PayMongo','" . $transamount . "')";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        } else {
            return true;
        }

    }

    function cashout($accID, $amount, $rec)
    {
        $fee = $amount;
        $enc = new encrypt();
        $deduct = $fee;

        $minus = floatval($fee);
        $bal = $this->getBal($accID);
        if ($bal == "Error") {
            return false;
        }
        $bal = floatval($bal);

        $amount = (float) $bal - $minus;
        $amount = number_format((float) $amount, 2);
        $amount = $this->prepareData($amount);
        $transamount = $this->prepareData('- ' . $deduct);
        $transamount = $enc->encrypt($transamount);
        $amount = $enc->encrypt($amount);

        $uuid = uniqid('', true);
        $uuid_str = str_replace('.', '', $uuid);
        $uid = substr($uuid_str, 0, 20);

        $ref = 'SPCO-' . date('YmdHis') . mt_rand(1000, 9999);

        $this->sql = "UPDATE Wallet SET Balance = '" . $amount . "' WHERE accountID = '" . $accID . "'";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        }

        $this->sql = "INSERT INTO Transactions (transactionID, accountID, referenceNum, transactionType, description, amount) VALUES ('" . $uid . "','" . $accID . "','" . $ref . "','Cash Out','Cashed Out to " . $rec . "','" . $transamount . "')";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        } else {
            return true;
        }

    }

    function sendFund($accID, $amount, $reciever)
    {
        if (!$this->recieveTransfer($reciever, $amount)) {
            return false;
        }
        $fee = $amount;
        $enc = new encrypt();
        $deduct = $fee;

        $minus = floatval($fee);
        $bal = $this->getBal($accID);
        if ($bal == "Error") {
            return false;
        }
        $bal = floatval($bal);

        $amount = (float) $bal - $minus;
        $amount = number_format((float) $amount, 2);
        $amount = $this->prepareData($amount);
        $transamount = $this->prepareData('- ' . $deduct);
        $transamount = $enc->encrypt($transamount);
        $amount = $enc->encrypt($amount);

        $uuid = uniqid('', true);
        $uuid_str = str_replace('.', '', $uuid);
        $uid = substr($uuid_str, 0, 20);

        $ref = 'SPSF-' . date('YmdHis') . mt_rand(1000, 9999);

        $this->sql = "UPDATE Wallet SET Balance = '" . $amount . "' WHERE accountID = '" . $accID . "'";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        }

        $this->sql = "INSERT INTO Transactions (transactionID, accountID, referenceNum, transactionType, description, amount) VALUES ('" . $uid . "','" . $accID . "','" . $ref . "','Transfer Funds','You sent a fund transfer','" . $transamount . "')";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        } else {
            return true;
        }

    }

    function recieveTransfer($accID, $amount)
    {
        $enc = new encrypt();
        $added = $amount;

        $add = floatval($amount);
        $bal = $this->getBal($accID);
        if ($bal == "Error") {
            return false;
        }
        $bal = floatval($bal);

        $amount = (float) $bal + $add;
        $amount = number_format((float) $amount, 2);
        $amount = $this->prepareData($amount);
        $transamount = $this->prepareData('+ ' . $added);
        $transamount = $enc->encrypt($transamount);
        $amount = $enc->encrypt($amount);

        $uuid = uniqid('', true);
        $uuid_str = str_replace('.', '', $uuid);
        $uid = substr($uuid_str, 0, 20);

        $ref = 'SPRF-' . date('YmdHis') . mt_rand(1000, 9999);

        $this->sql = "UPDATE Wallet SET Balance = '" . $amount . "' WHERE accountID = '" . $accID . "'";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        }

        $this->sql = "INSERT INTO Transactions (transactionID, accountID, referenceNum, transactionType, description, amount) VALUES ('" . $uid . "','" . $accID . "','" . $ref . "','Received Transfer','Received a fund transfer','" . $transamount . "')";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        } else {
            return true;
        }

    }

    function refundTicket($accID, $amount, $driverID)
    {
        $enc = new encrypt();
        $dnc = new decrypt();
        $amount = $dnc->decrypt($amount);
        if (!$this->driverRefund($driverID, $amount)) {
            return false;
        }
        $added = $amount;

        $add = floatval($amount);
        $bal = $this->getBal($accID);
        if ($bal == "Error") {
            return false;
        }
        $bal = floatval($bal);

        $amount = (float) $bal + $add;
        $amount = number_format((float) $amount, 2);
        $amount = $this->prepareData($amount);
        $transamount = $this->prepareData('+ ' . $added);
        $transamount = $enc->encrypt($transamount);
        $amount = $enc->encrypt($amount);

        $uuid = uniqid('', true);
        $uuid_str = str_replace('.', '', $uuid);
        $uid = substr($uuid_str, 0, 20);

        $ref = 'SPTR-' . date('YmdHis') . mt_rand(1000, 9999);

        $this->sql = "UPDATE Wallet SET Balance = '" . $amount . "' WHERE accountID = '" . $accID . "'";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        }

        $this->sql = "INSERT INTO Transactions (transactionID, accountID, referenceNum, transactionType, description, amount) VALUES ('" . $uid . "','" . $accID . "','" . $ref . "','Ticket Refund','Driver cancelled his trip','" . $transamount . "')";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        } else {
            return true;
        }

    }

    function driverRefund($accID, $amount)
    {
        $fee = $amount;
        $enc = new encrypt();
        $deduct = $fee;

        $minus = floatval($fee);
        $bal = $this->getBal($accID);
        if ($bal == "Error") {
            return false;
        }
        $bal = floatval($bal);

        $amount = (float) $bal - $minus;
        $amount = number_format((float) $amount, 2);
        $amount = $this->prepareData($amount);
        $transamount = $this->prepareData('- ' . $deduct);
        $transamount = $enc->encrypt($transamount);
        $amount = $enc->encrypt($amount);

        $uuid = uniqid('', true);
        $uuid_str = str_replace('.', '', $uuid);
        $uid = substr($uuid_str, 0, 20);

        $ref = 'SPTF-' . date('YmdHis') . mt_rand(1000, 9999);

        $this->sql = "UPDATE Wallet SET Balance = '" . $amount . "' WHERE accountID = '" . $accID . "'";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        }

        $this->sql = "INSERT INTO Transactions (transactionID, accountID, referenceNum, transactionType, description, amount) VALUES ('" . $uid . "','" . $accID . "','" . $ref . "','Customer Refund','Refunded a customer ticket','" . $transamount . "')";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        } else {
            return true;
        }

    }

    function terminalFee($accID)
    {
        $fee = 100;
        $enc = new encrypt();
        $deduct = $fee;

        $minus = floatval($fee);
        $bal = $this->getBal($accID);
        if ($bal == "Error") {
            return false;
        }
        $bal = floatval($bal);

        $amount = (float) $bal - $minus;
        $amount = number_format((float) $amount, 2);
        $amount = $this->prepareData($amount);
        $transamount = $this->prepareData('- ' . $deduct);
        $transamount = $enc->encrypt($transamount);
        $amount = $enc->encrypt($amount);

        $uuid = uniqid('', true);
        $uuid_str = str_replace('.', '', $uuid);
        $uid = substr($uuid_str, 0, 20);

        $ref = 'SPTF-' . date('YmdHis') . mt_rand(1000, 9999);

        $this->sql = "UPDATE Wallet SET Balance = '" . $amount . "' WHERE accountID = '" . $accID . "'";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        }

        $this->sql = "INSERT INTO Transactions (transactionID, accountID, referenceNum, transactionType, description, amount) VALUES ('" . $uid . "','" . $accID . "','" . $ref . "','Terminal Fee','Payed Terminal Fee','" . $transamount . "')";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        } else {
            return true;
        }

    }

    function purchaseTicket($accID, $price, $driverID)
    {
        if (!$this->customerPayment($driverID, $price)) {
            return false;
        }
        $fee = $price;
        $enc = new encrypt();
        $deduct = $fee;

        $minus = floatval($fee);
        $bal = $this->getBal($accID);
        if ($bal == "Error") {
            return false;
        }
        $bal = floatval($bal);

        $amount = (float) $bal - $minus;
        $amount = number_format((float) $amount, 2);
        $amount = $this->prepareData($amount);
        $transamount = $this->prepareData('- ' . $deduct);
        $transamount = $enc->encrypt($transamount);
        $amount = $enc->encrypt($amount);

        $uuid = uniqid('', true);
        $uuid_str = str_replace('.', '', $uuid);
        $uid = substr($uuid_str, 0, 20);

        $ref = 'SPPT-' . date('YmdHis') . mt_rand(1000, 9999);

        $this->sql = "UPDATE Wallet SET Balance = '" . $amount . "' WHERE accountID = '" . $accID . "'";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        }

        $this->sql = "INSERT INTO Transactions (transactionID, accountID, referenceNum, transactionType, description, amount) VALUES ('" . $uid . "','" . $accID . "','" . $ref . "','Purchased Ticket','Purchased a ticket','" . $transamount . "')";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        } else {
            return true;
        }

    }

    function customerPayment($accID, $amount)
    {
        $accID = $this->getDriverID($accID);
        $enc = new encrypt();
        $added = $amount;

        $add = floatval($amount);
        $bal = $this->getBal($accID);
        if ($bal == "Error") {
            return false;
        }
        $bal = floatval($bal);

        $amount = (float) $bal + $add;
        $amount = number_format((float) $amount, 2);
        $amount = $this->prepareData($amount);
        $transamount = $this->prepareData('+ ' . $added);
        $transamount = $enc->encrypt($transamount);
        $amount = $enc->encrypt($amount);

        $uuid = uniqid('', true);
        $uuid_str = str_replace('.', '', $uuid);
        $uid = substr($uuid_str, 0, 20);

        $ref = 'SPTP-' . date('YmdHis') . mt_rand(1000, 9999);

        $this->sql = "UPDATE Wallet SET Balance = '" . $amount . "' WHERE accountID = '" . $accID . "'";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        }

        $this->sql = "INSERT INTO Transactions (transactionID, accountID, referenceNum, transactionType, description, amount) VALUES ('" . $uid . "','" . $accID . "','" . $ref . "','Ticket Payment','Customer purchased a ticket','" . $transamount . "')";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        } else {
            return true;
        }

    }

    function setActiveTrip($accID, $tripCode, $deptime, $cap)
    {

        $busCode = $this->getBusCode($accID);

        $this->sql = "INSERT INTO TripHistory (accountID, tripCode, busCode, capacity, departureTime) VALUES ('" . $accID . "','" . $tripCode . "','" . $busCode . "','" . $cap . "', '" . $deptime . "')";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        } else {
            return true;
        }
    }

    function setTicket($accID, $tripID, $stop, $quantity, $price)
    {
        $enc = new encrypt();
        $price = $enc->encrypt($price);
        $this->sql = "INSERT INTO Tickets (accountID, tripID, stop, quantity, price) VALUES ('" . $accID . "','" . $tripID . "','" . $stop . "', '" . $quantity . "', '" . $price . "')";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        }

        $this->sql = "UPDATE TripHistory SET availableSeats = availableSeats + " . $quantity . " WHERE tripID = '" . $tripID . "'";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        } else {
            return true;
        }
    }

    function depart($tripID)
    {
        $this->sql = "UPDATE Tickets SET status = 'Used' WHERE tripID = '" . $tripID . "'";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        }


        $this->sql = "UPDATE TripHistory SET status = 'Departed' WHERE tripID = '" . $tripID . "'";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        } else {
            return true;
        }
    }

    function refund($tripID)
    {
        $driverID = $this->getDriverID($tripID);
        $this->sql = "SELECT accountID, price FROM Tickets WHERE tripID = '" . $tripID . "'";
        $result = mysqli_query($this->connect, $this->sql);
        while ($row = mysqli_fetch_assoc($result)) {
            if (!$this->refundTicket($row["accountID"], $row["price"], $driverID)) {
                return false;
            }
        }

        $this->sql = "UPDATE Tickets SET status = 'Refunded' WHERE tripID = '" . $tripID . "'";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        }


        $this->sql = "UPDATE TripHistory SET status = 'Canceled' WHERE tripID = '" . $tripID . "'";
        if (!mysqli_query($this->connect, $this->sql)) {
            return false;
        } else {
            return true;
        }

    }

}

?>