<?php
session_start();
if(!array_key_exists('loggedIN',$_SESSION) && empty($_SESSION['loggedIN'])) {
    header('Location: ../');
    die();
}

require '../decrypt.php';

$conn = mysqli_connect("localhost", "jamora", "sulpher45", "jamora");
$sql = mysqli_query($conn, "SELECT a.firstName, a.lastName, d.accountID, d.licenseID, d.busCode, d.isVerified FROM DriverDetails d, Accounts a WHERE d.accountID = a.accountID");
$decrypt = new decrypt();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500&display=swap" rel="stylesheet">
  <title>ShuttlePass</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="../../css/driverApp.css">
  <link rel="stylesheet" href="../../css/custom.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
</head>

<body>
  <div class="background-img"> </div>
  <div class="greetings">
    <?php include "../navbar.php" ?>
    <div class="content-main">
      <div class="card card-outline rounded-0 card-navy">
        <div class="card-header">
          <h3 class="card-title">Driver List</h3>
        </div>

        <table class="table table-striped table-bordered" id="list">
          <thead>
            <tr>
              <th>Driver ID</th>
              <th>Name</th>
              <th>License ID</th>
              <th>Bus Code</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>


            <?php
            $i = 0;
            if (mysqli_num_rows($sql) > 0) {
              while ($row = $sql->fetch_assoc()) {
                $field1name = $row["accountID"];
                $field2name = $decrypt->decryptEmail($row['licenseID']);
                $field3name = $row["busCode"];
                $field4name = $row["isVerified"];
                $field5name = $decrypt->decrypt($row['firstName']) . " " . $decrypt->decrypt($row['lastName']);
                if ($field4name == 1) {
                  $app = "none";
                  $deact = "inline";
                } else {
                  $app = "inline";
                  $deact = "none";
                }

                echo '
                                <input type="hidden" id="' . $row['accountID'] . '-reason" value="' . $field4name . '">
                                <tr id="' . $row['accountID'] . '">
                                    <td>' . $field1name . '</td> 
                                    <td>' . $field5name . '</td> 
                                    <td>' . $field2name . '</td> 
                                    <td>' . $field3name . '</td>
                                    <td><center>';
                echo '<button id="approve' . $i . '" style="display: ' . $app . ';" class="btn btn-primary action-btn edit-btn" onclick="changeStatus(' . $i . ', \'activ\', \'' . $row['accountID'] . '\')">Approve</button>';
                echo '<button id="deny' . $i . '" style="display: ' . $deact . ';" class="btn btn-danger action-btn delete-btn" onclick="changeStatus(' . $i . ', \'deact\', \'' . $row['accountID'] . '\')">Deactivate</button>';
                echo '</center></td>
                </tr>';
                $i++;
              }
            }
            ?>
          <tbody>
        </table>
      </div>
    </div>
  </div>
  <script>
    var xhttp = new XMLHttpRequest();
    function changeStatus(e, status, accID) {
      var url;
      if (status == 'activ') {
        document.getElementById('approve' + e).style.display = 'none';
        document.getElementById('deny' + e).style.display = 'inline';
        url = "activate.php";
      } else {
        document.getElementById('deny' + e).style.display = 'none';
        document.getElementById('approve' + e).style.display = 'inline';
        url = "deactivate.php";
      }
      var urlData = url + "?accID=" + accID;
      xhttp.open("POST", urlData, true);
      xhttp.send();
      xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          var res = this.responseText;
          alert(res);
        }
      };
    }
  </script>
</body>

</html>