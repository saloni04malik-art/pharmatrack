<?php
session_start();

$conn = mysqli_connect("localhost","root","","pharma");
if(!$conn){
    echo "connection failed";
    exit();
}

$pemail = $_POST['pemail'];
$ppassword = $_POST['ppassword'];

$q = "SELECT * FROM pharmacy WHERE pemail='$pemail' AND ppassword='$ppassword'";
$r = mysqli_query($conn, $q);

if(mysqli_num_rows($r) == 1){

    $row = mysqli_fetch_assoc($r);

    $_SESSION['phar_id'] = $row['phar_id'];   
    $_SESSION['pname']   = $row['pname'];   

    header("Location: pharmacy_dashboard.html");
    exit();
} 
else {
    echo "<h3>Invalid Credentials</h3>";
    echo '<a href="pharmacy_login.html">← Back to Login</a><br>';
    echo '<a href="welcome.html">Back to Home</a>';
}

mysqli_close($conn);
?>
