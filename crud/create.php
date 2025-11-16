<?php 
    include "../connection.php";
    if (!$connection) {
        die("Koneksi Gagal: " . mysqli_connect_error());
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Ambil data dari tambah_film.php
        $judul = $_POST['judul'];
        $sutradara = $_POST['sutradara'];
        $harga = $_POST['harga_tiket'];

        $sql = "INSERT INTO film(judul_film, sutradara, harga_tiket) VALUES (?, ?, ?)";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("ssi", $judul, $sutradara, $harga);
        if($stmt->execute()){
            // Redirect ke index.php
            header("Location: ../index.php");
            exit();
        } else {
            echo "Gagal Menambahkan Data Film: " . $stmt->error;
        }
        $stmt->close();
        $connection->close();
    } else {
        echo "Akses tidak valid.";
    }
?>