<?php 
    include "../connection.php";
    if(!$connection){
        die("Koneksi gagal: " . mysqli_connect_error());
    }

    if (isset($_GET['id_film'])) {
        $id_film = $_GET['id_film'];

        $sql = "DELETE FROM film WHERE id_film = ?";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("i", $id_film);

        if($stmt->execute()){
            // Redirect ke index.php
            header("Location: ../index.php");
            exit();
        } else {
            echo "Gagal Menghapus Data Film: " . $stmt->error;
        }

        $stmt->close();
        $connection->close();
    } else {
        echo "ID Film Tidak Ditemukan.";
    }
?>