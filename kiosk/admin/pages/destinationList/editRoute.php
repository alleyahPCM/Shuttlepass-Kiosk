<?php
$conn = mysqli_connect("localhost", "jamora", "sulpher45", "jamora");



if (isset($_GET['desID']) && isset($_GET['editOrigin']) && isset($_GET['editDestination']) && isset($_GET['editVia']) && isset($_GET['editRoute']) && isset($_GET['editFare'])) {
  $desID = $_GET['desID'];
  $origin = $_GET['editOrigin'];
  $destination = $_GET['editDestination'];
  $via = $_GET['editVia'];
  $stops = $_GET['editRoute'];
  $fare = $_GET['editFare'];
  
  $sqlQuery = "UPDATE `Destinations` SET `origin`= '" .$origin."', `destination` = '" .$destination."', `via` = '" .$via."', `stops`= '" .$stops."', `fare` = '" .$fare."' WHERE tripCode = " .$desID."";

  if (mysqli_query($conn, $sqlQuery)) {
    $response = "200";
  } else {
    $response = "Error: ".mysqli_error($conn);
  }

  //Send the response back to the client
  echo $response;
}
?>
