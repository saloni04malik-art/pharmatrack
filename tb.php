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

    $q1 = "CREATE TABLE user (
         user_id int auto_increment PRIMARY KEY,
         uname varchar(10) NOT NULL,
         uemail varchar(50) NOT NULL UNIQUE,
         upassword varchar(20) NOT NULL
        )";
    $r1 = mysqli_query($conn, $q1);
    if($r1)
    {
        echo"<br> 'user' table created successfully";
    }
    else
    {
        echo"<br> failed to create 'user' table"; 
    }

    $q2 = "CREATE TABLE pharmacy (
         phar_id int auto_increment PRIMARY KEY,
         pname varchar(10) NOT NULL,
         pemail varchar(50) NOT NULL UNIQUE,
         ppassword varchar(20) NOT NULL,
         phone varchar(20),
         address varchar(50)
        )";
    $r2 = mysqli_query($conn, $q2);
    if($r2)
    {
        echo"<br> 'pharmacy' table created successfully";
    }
    else
    {
        echo"<br> failed to create 'pharmacy' table"; 
    }

    $q3 = "CREATE TABLE medicine (
    med_id int auto_increment PRIMARY KEY,
    med_name varchar(50) NOT NULL,
    brand varchar(50),
    med_type varchar(50),
    price int,
    quantity int CHECK(quantity >= 0),
    balance int CHECK(balance >= 0)
    )";
    $r3 = mysqli_query($conn, $q3);
    if($r3)
    {
        echo"<br> 'medicine' table created successfully";
    }
    else
    {
        echo"<br> failed to create 'medicine' table"; 
    }

    $q4 = "CREATE TABLE pharmacy_medicine (
    phar_id int,
    med_id int,
    price int,
    quantity int CHECK(quantity >= 0),
    balance int CHECK(balance >= 0),
    PRIMARY KEY (phar_id, med_id),
    FOREIGN KEY (phar_id) REFERENCES pharmacy(phar_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (med_id) REFERENCES medicine(med_id)
        ON DELETE CASCADE ON UPDATE CASCADE
    )";
    $r4 = mysqli_query($conn, $q4);
    if($r4)
    {
        echo"<br>'pharmacy_medicine' table created successfully";
    }
    else
    {
        echo"<br> failed to create 'pharmacy_medicine' table"; 
    }
    mysqli_close($conn);
?>    
    