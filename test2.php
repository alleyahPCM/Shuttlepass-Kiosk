<?php
require "DataBase.php";
$db = new DataBase();

$db->dbConnect();
$currBal = $db->getBal($_GET['accnum']);
$compare = $currBal;
$fee = number_format("100", 2);

echo $currBal;
echo "<br>".$fee;
if ($compare >= $fee) {
echo "<br>fuck you aliya";
}
?>