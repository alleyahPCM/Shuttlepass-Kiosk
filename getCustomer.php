<?php
$conn = mysqli_connect("localhost", "jamora", "sulpher45", "jamora");
$getID = mysqli_query($conn, "SELECT tripID FROM TripHistory WHERE accountID = '".$_GET['accid']."' AND status = 'Available' ORDER BY timestamp DESC LIMIT 1");
$get = mysqli_fetch_assoc($getID);
$tripID = $get["tripID"];
$rows = mysqli_query($conn, "SELECT * FROM Tickets WHERE tripID = '".$tripID."' AND status = 'Active' ORDER BY dateOfPurchase DESC");
?>	
<?php foreach ($rows as $row): ?>
  <tr>
    <td>
      <?php echo $row["quantity"]; ?>
    </td>
    <td>
<?php echo $row["accountID"]; ?>
    </td>
  </tr>
<?php endforeach; ?>