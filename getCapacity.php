<?php
$conn = mysqli_connect("localhost", "jamora", "sulpher45", "jamora");
$getID = mysqli_query($conn, "SELECT * FROM TripHistory WHERE accountID = '".$_GET['accid']."' AND status = 'Available' ORDER BY timestamp DESC LIMIT 1");
$get = mysqli_fetch_assoc($getID);
?>	
<p>Capacity: <?php echo $get['availableSeats'];?> / <?php echo $get['capacity'];?> </p>