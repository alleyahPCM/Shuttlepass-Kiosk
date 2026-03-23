<?php
$conn = mysqli_connect("localhost", "jamora", "sulpher45", "jamora");

if (isset($_GET['origin']) && isset($_GET['destination']) && isset($_GET['via']) && isset($_GET['route']) && isset($_GET['fare'])) {
  $origin = $_GET['origin'];
  $destination = $_GET['destination'];
  $via = $_GET['via'];
  $stops = $_GET['route'];
  $fare = $_GET['fare'];

  $sqlQuery = "INSERT INTO Destinations (origin, destination, via, stops, fare) VALUES ('$origin', '$destination', '$via', '$stops', '$fare')";

  if (mysqli_query($conn, $sqlQuery)) {
    $response = "Data inserted successfully!";
  } else {
    $response = "Error: ".mysqli_error($conn);
  }

  // Send the response back to the client
  echo $response;
}
?>