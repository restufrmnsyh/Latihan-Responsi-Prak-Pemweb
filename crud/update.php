<?php 
    include "../connection.php";
    if(!$connection){
        die("Koneksi Gagal: " . mysqli_connect_error());
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        // Ambil data dari form edit.php
        $id_film = $_POST['id_film'];
        $judul = $_POST['judul'];
        $sutradara = $_POST['sutradara'];
        $harga = $_POST['harga_tiket'];

        //Query update data dengan prepared statement
        $sql = "UPDATE film SET judul_film = ?, sutradara = ?, harga_tiket = ? WHERE id_film = ?";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("ssii", $judul, $sutradara, $harga, $id_film);

        if ($stmt->execute()) {
            header("Location: ../index.php"); // Redirect ke index.php
            exit();
        } else {
            echo "Gagal Update Data Film: " . $stmt->error;
        }
        $stmt->close();
        $connection->close();
    } else {
        echo "Akses tidak valid.";
    }
?>