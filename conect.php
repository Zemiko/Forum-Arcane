<?php
    $host="localhost";
    $user="root";
    $pass="";
    $database="zajaczkowskid_projekt";
    
    $connection=mysqli_connect($host, $user, $pass, $database);
    if(!$connection)
    {
        echo "Brak połączenia!";
        exit();
    }
?>