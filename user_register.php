<?php
$conn = mysqli_connect("localhost", "root", "", "pharma");

if(!$conn){
    echo "Connection failed";
    exit();
}

$uname = $_POST["uname"];
$uemail = $_POST["uemail"];
$upassword = $_POST["upassword"];

$q = "INSERT INTO user (uname, uemail, upassword)
      VALUES ('$uname', '$uemail', '$upassword')";

if(mysqli_query($conn, $q)){
    echo "<h2>Registration Successful!</h2>";

    echo "<a href='user_register.html'>&larr; Back to Form</a><br>";
    echo "<a href='user_login.html'>Go to Login</a><br>";
    echo "<a href='search.html'>Go to Dashboard (Search Medicines)</a>";
}

else{
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
