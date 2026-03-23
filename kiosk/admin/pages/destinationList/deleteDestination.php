<?php
$conn = mysqli_connect("localhost", "jamora", "sulpher45", "jamora");

if ( isset($_GET['desID']) ) {
  $desID = $_GET['desID'];

  $sqlQuery = "UPDATE `Destinations` SET `isActive`= 0 WHERE tripCode = " .$desID."";

  if (mysqli_query($conn, $sqlQuery)) {
    $response = "200";
  } else {
    $response = "Error: ".mysqli_error($conn);
  }

  // Send the response back to the client
  echo $response;
}
?>