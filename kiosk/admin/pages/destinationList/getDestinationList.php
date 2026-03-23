<?php
$conn = mysqli_connect("localhost", "jamora", "sulpher45", "jamora");
$rows = mysqli_query($conn, "SELECT tripCode, origin, destination, via, stops, fare FROM Destinations WHERE isActive = 1");
?>
<?php foreach ($rows as $row): ?>
  <tr>
    <td>
      <?php echo $row["origin"]; ?>
    </td>
    <td>
      <?php echo $row["destination"]; ?>
    </td>
    <td>
      <?php echo $row["via"]; ?>
    </td>
    <td>
      <button class="action-btn view-stops" onlick="openViewStop()" data-stops="<?php echo $row['stops'];?>" data-prices="<?php echo $row['fare'];?>">View Stops</button>
    </td>
    <td>
      <center>
	<button class="action-btn btn btn-danger" onclick="deleteDestination(<?php echo $row['tripCode']; ?>)">Delete</button>
    <button class="action-btn btn btn-primary" onclick="editDestination('<?php echo $row['tripCode']; ?>', '<?php echo $row['origin']; ?>', '<?php echo $row['destination']; ?>', '<?php echo $row['via']; ?>', '<?php echo $row['stops']; ?>', '<?php echo $row['fare']; ?>')">Edit</button>
</center>
    </td>
  </tr>
<?php endforeach; ?>