<?php
include "../connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    // Cek konfirmasi password
    if ($password !== $confirm) {
        echo "Konfirmasi Password tidak sesuai.";
        exit();
    }

    // Cek apakah username sudah terdaftar
    try {
        $cek = $connection->prepare("SELECT * FROM users WHERE username = ?");
        $cek->bind_param("s", $username);
        $cek->execute();
        $result = $cek->get_result();

        if ($result->num_rows > 0) {
            echo "Username sudah terdaftar.";
            exit();
        }
        $cek->close();
    } catch (mysqli_sql_exception $e) {
        echo "Terjadi kesalahan: " . $e->getMessage();
        exit();
    }

    //Simpan data ke database
    try {
        $sql = "INSERT INTO users (nama_lengkap, username, password) VALUES (?, ?, ?)";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param('sss', $fullname, $username, $password);

        if ($stmt->execute()) {
            header("Location: ../view/login.php");
            exit();
        } else{
            echo "Registrasi gagal. ERROR: " . $stmt->error;
        }
        $stmt->close();
    } catch (mysqli_sql_exception $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
