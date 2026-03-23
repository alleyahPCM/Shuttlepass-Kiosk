<?php
$conn = mysqli_connect("localhost", "jamora", "sulpher45", "jamora");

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
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="../../css/driverApp.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
</head>

<body>
<div class="background-img"> </div>
<div class="greetings">
  <?php include "../navbar.php" ?>

  <div class="card card-outline rounded-0 card-navy">
	<div class="card-header">
		<h3 class="card-title">Absent Requests</h3>
	</div>
	<div class="card-body">
		<div class="container-fluid">
			<div id="msg"></div>
			<form id="leavereq">
				<div class="fgroup">
					<label for="request">Leave type</label>
					<select name="request_leave" id="request_leave" class="form-control">
						<option class="option1" value="">Select</option>
						<option value="Annual leave">Annual leave</option>
						<option value="1/2 Annual Leave">1/2 Annual Leave</option>
						<option value="1/4 Annual Leave">1/4 Annual Leave</option>
						<option value="Vacation Leave">Vacation Leave</option>
						<option value="Medical Leave">Medical Leave </option>
					</select>
				</div><br>
				<div class="fgroup">
					<label>
						<h6>Date Range</h6>
					</label>
					<label for="date_start">Date Start</label>
					<input type="date" id="date_start" name="date_start" class="form-control"
						style="margin-bottom: 10px;" onkeydown="return false">
					<label for="date_end">Date End</label>
					<input type="date" id="date_end" name="date_end" class="form-control" onkeydown="return false">
				</div><br>
				<div class="fgroup">
					<label for="reason">Reason For Request</label>
					<textarea id="reason" name="reason" rows="6" cols="68" placeholder="Enter Text here...."
						maxlength="200" class="form-control"></textarea>
				</div>
			</form>
		</div>
	</div>
	<div class="card-footer">
		<div class="col-md-12">
			<div class="row" style="float: right;">
				<button type="submit" class="btn btn-sm btn-primary" form="leavereq"
					onclick="modal(event)">Submit</button>
			</div>
		</div>
	</div>
</div>

</div>
</body>