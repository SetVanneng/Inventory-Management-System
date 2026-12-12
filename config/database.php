<?php

    function getDatabase(){
        $host = "localhost";
        $user = "root";
        $password = "neng2025#$!";
        $db_name = "inventory_management";

        $conn = mysqli_connect($host, $user, $password, $db_name);

        if(!$conn){
            error_log("Database connection failed: ". mysqli_connect_error());
            die("Database connection failed!");
        }
        else{
            // echo "Connected db successfully!";
        }

        mysqli_set_charset($conn, "utf8mb4");
        return $conn;
    }

    getDatabase();

?>