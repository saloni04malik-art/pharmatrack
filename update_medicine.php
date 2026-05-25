<?php
$conn = mysqli_connect("localhost","root","","pharma");

$med_id = $_GET['med_id'];
$phar_id = $_GET['phar_id'];

$q = "SELECT * FROM pharmacy_medicine pm 
      JOIN medicine m ON pm.med_id = m.med_id
      WHERE pm.med_id=$med_id AND pm.phar_id=$phar_id";

$r = mysqli_query($conn, $q);
$data = mysqli_fetch_assoc($r);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Medicine</title>
</head>
<body>

<h2>Edit Medicine: <?php echo $data['med_name']; ?></h2>

<form action="update_medicine_process.php" method="POST">
    <input type="hidden" name="med_id" value="<?php echo $med_id; ?>">
    <input type="hidden" name="phar_id" value="<?php echo $phar_id; ?>">

    Price: <input type="number" name="price" value="<?php echo $data['price']; ?>"><br><br>
    Quantity: <input type="number" name="quantity" value="<?php echo $data['quantity']; ?>"><br><br>
    Balance: <input type="number" name="balance" value="<?php echo $data['balance']; ?>"><br><br>

    <input type="submit" value="Update">
</form>

</body>
</html>
