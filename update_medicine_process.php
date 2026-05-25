<?php
$conn = mysqli_connect("localhost","root","","pharma");

$med_id = $_POST['med_id'];
$phar_id = $_POST['phar_id'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];
$balance = $_POST['balance'];

$q = "UPDATE pharmacy_medicine 
      SET price='$price', quantity='$quantity', balance='$balance'
      WHERE med_id=$med_id AND phar_id=$phar_id";

if(mysqli_query($conn, $q)) {
    echo "Updated successfully!";
    echo "<br><a href='view_stock.php'>Back to stock</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
