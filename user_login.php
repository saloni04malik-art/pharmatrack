
<?php
$conn = mysqli_connect("localhost", "root", "", "pharma");

if(!$conn){
    echo "Connection failed";
    exit();
}

$uemail = $_POST['uemail'];
$upassword = $_POST['upassword'];

$q = "SELECT * FROM user WHERE uemail='$uemail' AND upassword='$upassword'";
$r = mysqli_query($conn, $q);

if(mysqli_num_rows($r) == 1){
    header("Location: user_dashboard.html");
    exit();
} 
else {
    echo "<h3>Invalid Credentials</h3>";
    echo '<a href="user_login.html">← Back to Login</a><br>';
    echo '<a href="welcome.html">Back to Home</a>';
}

mysqli_close($conn);
?>
