<?php
require "DataBase.php";
if (isset($_GET['FMfcgzGsmhglzmvKksqvfjCvqzBPNnnK'])) {
    $accID = $_GET['FMfcgzGsmhglzmvKksqvfjCvqzBPNnnK'];
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700" rel="stylesheet">
    <title>Password Reset</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <link rel="stylesheet" href="../kiosk/css/details.css">
</head>

<body>
    <!--<div class="background-img"> </div>-->
    <div class="form-container">
        <h1>ShuttlePass</h1>
        <div class="signin-form">
            <form id="changePasswordForm" method="post" onsubmit="changePassword(event)">
                <p>Please Enter Your New Password</p>
                <div id="message"></div>
                <div class="form-group">
                    <label>PASSWORD</label>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Password"
                        required>
                </div>
                <div class="form-group">
                    <label>CONFIRM PASSWORD</label>
                    <input type="password" class="form-control" name="confirm_password" id="confirm_password"
                        placeholder="Confirm Password" required>
                </div>
                <div class="form-group form-group-btn">
                    <input type="submit" name="changePassBtn" class="btn btn-primary btn-lg" />
                </div>
            </form>
        </div>
    </div>
    <script type="text/javascript">
        var xhttp = new XMLHttpRequest();

        function changePassword(e) {
            var data = $("#changePasswordForm").serialize();
            var url = "forgotChangePass.php?";
            var accID = "accID=<?php echo $accID; ?>";
            var urlData = url + accID + "&" + data;
            console.log(urlData);
            xhttp.open("POST", urlData, true);
            xhttp.send();
            xhttp.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    var res = this.responseText;
                    console.log(res);
                    if (res === "changeSUCC") {
                        document.getElementById("message").innerHTML = "";
                        $("#message").append('<p class="text-warning">' + res + '</p>');
                    } else {
                        alert(res);
                    }
                }
            };
            e.preventDefault();
        }

    </script>
</body>

</html>