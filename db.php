<?php
    $conn=mysqli_connect("localhost","root","");
    if($conn)
    {
        echo"connected<br>";
    }
    else
    {
        echo"connection failed";
        exit();
    }

    $q1="create database pharma";
    $r1=mysqli_query($conn,$q1);
    if($r1)
    {
        echo"database created";
    }
    else
    {
        echo"failed to create the database";
    }
    mysqli_close($conn);
?>    
    