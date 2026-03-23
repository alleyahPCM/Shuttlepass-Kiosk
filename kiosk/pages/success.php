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
    <link rel="stylesheet" href="../css/success.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
</head>


</head>

<body>
    <div class="background-img"> </div>
    <div class="content-main">
        <div class="content-info">
        <h1>Purchase Complete</h1>
        <h2> <b>Thank you for your Purchase!</b> </h2>
        <br>
        <div id="countdown">10</div>
	<button class="cancel-button" onclick="location.href='index.php'">Exit</button>
        </div>
        
</div>
</body>
<script>function countdown() {
  const countdownElement = document.getElementById('countdown');
  let timeLeft = 10;
  const intervalId = setInterval(() => {
    timeLeft--;
    countdownElement.textContent = timeLeft;
    if (timeLeft <= 0) {
      clearInterval(intervalId);
      window.location.href = 'index.php';
    }
  }, 1000);
}

countdown();</script>

<script src="../js/page.js"></script>

</html>


