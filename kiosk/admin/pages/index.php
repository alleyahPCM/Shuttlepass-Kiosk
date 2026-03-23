<?php 
session_start();
if(array_key_exists('loggedIN',$_SESSION) && !empty($_SESSION['loggedIN'])) {
    header('Location: driverApproval/');
    die();
}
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
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="../css/index.css">
</head>

<body>
  <div class="background-img"> </div>


  <div class="greetings">
    <h2> Login</h2>

    <form id="loginForm" method="post" onsubmit="login(event)">
      <div class="form-floating mb-3">
        <input type="email" class="form-control" name="email" id="email" placeholder="Email Address">
        <label for="email">Email address</label>
      </div>
      <div class="form-floating">
        <input type="password" class="form-control" name="password" id="password" placeholder="Password">
        <label for="password">Password</label>
      </div>


      <div class="button">
        <input  type="submit" class="btn custom-button btn-block mb-4" value="Login"/>
      </div>
    </form>

    <footer>
      <h5 style="margin-top: 40px;">&copy;ShuttlePass</h5>
    </footer>
  </div>

</body>
<script>
$(document).ready(function() {
  $('.form-floating input').each(function() {
    if ($(this).val()) {
      $(this).addClass('filled');
    }
  });

  $('.form-floating input').on('blur', function() {
    if ($(this).val()) {
      $(this).addClass('filled');
    } else {
      $(this).removeClass('filled');
    }
  });
});

function login(e) {
  e.preventDefault();
  var xhttp = new XMLHttpRequest();
  var data = $("#loginForm").serialize();
  data = decodeURIComponent(data);
  var url = "login.php";
  var urlData = url + "?" + data;
console.log(urlData);
  xhttp.open("POST", urlData, true);
  xhttp.send();
  xhttp.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      var res = this.responseText;
      if (res == "success") {
        document.location.href = "driverApproval/";
      } else {
        alert(res);
      }
    }
  };
}
</script>

</html>