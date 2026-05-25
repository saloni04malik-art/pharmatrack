<?php
$conn = mysqli_connect("localhost","root","","pharma");

$med_id = $_GET['med_id'];
$phar_id = $_GET['phar_id'];

$q = "DELETE FROM pharmacy_medicine WHERE med_id=$med_id AND phar_id=$phar_id";

if(mysqli_query($conn, $q)) {
    echo "Medicine deleted!";
    echo "<br><a href='view_stock.php'>Back to stock</a>";
} else {
    echo "Error deleting record!";
}
?>
