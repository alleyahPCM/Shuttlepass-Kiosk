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
    <link rel="stylesheet" href="../css/index.css">
</head>

<body>
    <div class="background-img"> </div>


        <div class="greetings">
        <h2> Welcome to</h2>
        
        <div class="station">
        <?php
        $text = "ShuttlePass Terminal";
        ?>
        <div id="my-div"><?php echo !empty($text) ? $text : 'Insert Terminal Station Here'; ?></div>
        </div>
       
        <div class="button"> 
        <a  href="listing.php" onclick="window.location.href = 'listing.php'; return false;"> 
           Purchase Ticket 
           </a>
</div>
<footer> <h5 style="margin-top: 40px;">&copy;ShuttlePass</h5></footer>
       </div>
       
</body>
<script>
    
</script>
</html>