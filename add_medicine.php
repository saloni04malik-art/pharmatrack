<?php
$conn = mysqli_connect("localhost","root","","pharma");
if($conn){
    echo "connected<br>";
} else {
    echo "connection failed";
    exit();
}

$med_name = $_POST['med_name'];
$brand = $_POST['brand'];
$med_type = $_POST['med_type'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];
$balance = $_POST['balance'];
$phar_id = $_POST['phar_id'];

$q1 = "INSERT INTO medicine (med_name, brand, med_type, price, quantity, balance)
       VALUES ('$med_name', '$brand', '$med_type', '$price', '$quantity', '$balance')";
$r1 = mysqli_query($conn, $q1);

if($r1){
    $med_id = mysqli_insert_id($conn);

    $q2 = "INSERT INTO pharmacy_medicine (phar_id, med_id, price, quantity, balance)
           VALUES ('$phar_id', '$med_id', '$price', '$quantity', '$balance')";
    $r2 = mysqli_query($conn, $q2);

    if($r2){
        echo "Medicine added successfully and linked to pharmacy!";
    } else {
        echo "Error linking pharmacy and medicine: " . mysqli_error($conn);
    }

} else {
    echo "Error adding medicine: " . mysqli_error($conn);
}

mysqli_close($conn);

echo "<br><br><a href='pharmacy_dashboard.html'>Back to Dashboard</a>";
echo "<br><a href='welcome.html'>Home</a>";
?>
