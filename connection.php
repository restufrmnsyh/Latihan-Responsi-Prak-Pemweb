<?php 
    $hostname = "localhost";
    $username = "root";
    $password = "";
    $port = "3306";
    $database = "bioskop";

    $connection = null;
    try {
        $connection = new mysqli(
            $hostname,
            $username,
            $password,
            $database,
            $port
        );
    } catch (mysqli_sql_exception $e) {
        echo "Koneksi gagal" . $e->getMessage();
    }
?>