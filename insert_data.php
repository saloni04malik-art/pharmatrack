<?php
 $conn=mysqli_connect("localhost","root","","pharma");
    if($conn)
    {
        echo"connected<br>";
    }
    else
    {
        echo"connection failed";
        exit();
    }

$q1 = "INSERT INTO user (uname, uemail, upassword)
        VALUES ('Asha', 'asha@example.com', 'Asha123')";
$r1 = mysqli_query($conn, $q1);
    if($r1)
    {
        echo"<br> user data inserted";
    }
    else
    {
        echo"<br> user insert failed: ".mysqli_error($conn);
    }

$q2 = "INSERT INTO pharmacy (pname, pemail, ppassword, phone, address)
        VALUES ('CityCare', 'citycare@example.com', 'pharma123', '9876543210', 'mapusa bus stand')";
$r2 = mysqli_query($conn, $q2);
    if($r2)
    {
        echo"<br> pharmacy data inserted";
    }
    else
    {
        echo"<br> pharmacy insert failed: ".mysqli_error($conn);
    }

$q3 = "INSERT INTO medicine (med_name, brand, med_type, price, quantity, balance)
        VALUES ('Paracetamol','Cipla','Tablet',25,100,100),
               ('Amoxicillin','SunPharma','Capsule',60,50,50),
               ('Cetirizine','Dr Reddy','Tablet',20,75,75)";
$r3 = mysqli_query($conn, $q3);
if($r3)
    {
        echo"<br> medicine data inserted";
    }
    else
    {
        echo"<br> medicine insert failed: ".mysqli_error($conn);
    }

$q4 = "INSERT INTO pharmacy_medicine (phar_id, med_id, price, quantity, balance)
        VALUES (1,1,25,100,100),
               (1,2,60,50,50),
               (1,3,20,75,75)";
$r4 = mysqli_query($conn, $q4);
if($r4)
    {
        echo"<br> pharmacy_medicine data inserted";
    }
    else
    {
        echo"<br> pharmacy_medicine insert failed: ".mysqli_error($conn);
    }

mysqli_close($conn);
?>
