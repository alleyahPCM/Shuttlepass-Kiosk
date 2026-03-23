<?php
require_once 'phpqrcode/qrlib.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500&display=swap" rel="stylesheet">
    <title>ShuttlePass</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="../css/qr.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
</head>


</head>

<body>
    <div class="background-img"> </div>
    <div class="content-main">
        <div class="head-title">
            <button id="go-back" onclick="goBack()"><i class="fas fa-arrow-left"></i></button>
            <h1>Scan QR</h1>
        </div>
        <div class="price">
            <div>
                <h3> Price:
                    <?php 
                    echo 'Php ' . $_GET['price'] . '.00';
                    $qrContent = 'SHUTTLEpass;{"tripID":"' . $_GET['tripID'] . '", "origin":"' . $_GET['origin'] . '", "stop":"' . $_GET['stop'] . '", "quantity":"' . $_GET['quantity'] . '", "price":"' . $_GET['price'] . '"}';
                    ?>
                </h3>
            </div>
        </div>
        <div class="qr-code">
                <img style="width:50%; height:50%; margin: auto;" src='<?php echo "generate.php?json=".$qrContent;?>' />

        </div><center>
        <button class="cancel-button" onclick="location.href='success.php'">
            Complete
        </button></center>
    </div>
</body>

<script src="../js/page.js"></script>

</html>