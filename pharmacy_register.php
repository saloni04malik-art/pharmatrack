<?php
$conn = mysqli_connect("localhost","root","","pharma");

if(!$conn){
    echo "connection failed";
    exit();
}

$pname     = $_POST["pname"];
$pemail    = $_POST["pemail"];
$ppassword = $_POST["ppassword"];
$phone     = $_POST["phone"];
$address   = $_POST["address"];

$q = "INSERT INTO pharmacy (pname, pemail, ppassword, phone, address)
      VALUES ('$pname', '$pemail', '$ppassword', '$phone', '$address')";

if(mysqli_query($conn, $q)){
    echo "<h2>Registration Successful!</h2>";

    echo "<a href='pharmacy_register.html'>&larr; Back to Form</a><br>";
    echo "<a href='pharmacy_login.html'>Go to Login</a><br>";
    echo "<a href='add_medicine.html'>Go to Dashboard (Add Medicine)</a>";  // ⭐ NEW LINK
}

else{
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
