<?php
$conn = mysqli_connect("localhost", "jamora", "sulpher45", "jamora");
$rows = mysqli_query($conn, "SELECT * FROM TripHistory t, Destinations d, Accounts a WHERE d.tripCode = t.tripCode AND a.accountID = t.accountID AND a.deactivated = 0 AND t.status = 'Available'");
?>
<?php foreach ($rows as $row): ?>
  <tr onclick=toDetails("details.php?tripCode=<?php echo $row['tripID']; ?>")>
    <td>
      <?php echo $row["availableSeats"]; ?> / <?php echo $row["capacity"]; ?>
    </td>
    <td>
      <?php echo $row["busCode"]; ?>
    </td>
    <td>
      <?php echo $row["departureTime"]; ?>
    </td>
    <td>
      <?php echo $row["destination"]; ?>
    </td>
    <td>
      <?php if ($row["via"] == "") {
        echo "---";
      } else {
        echo $row["via"];
      } ?>
    </td>
  </tr>
<?php endforeach; ?>