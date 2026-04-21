<?php
    $conn=new mysqli("localhost", "root", "", "studentdb");
    if(!$conn) {
        // echo "Database Connection is Sucessfull";
        die(mysqli_error($con));
    }