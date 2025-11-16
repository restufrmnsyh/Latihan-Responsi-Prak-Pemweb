<?php 
    include "../connection.php";
    session_start();

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $username = $_POST['username'];
        $password = $_POST['password'];

        try{
            // Cek data user berdasarkan username
            $sql = "SELECT id_user, nama_lengkap, password FROM users WHERE username = ? LIMIT 1";
            $stmt = $connection->prepare($sql);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();

            if($stmt->num_rows > 0){
                $stmt->bind_result($id, $fullname, $db_password);
                $stmt->fetch();

                //Cocokkan Password
                if($password === $db_password){
                    $_SESSION['nama_lengkap'] = $fullname;
                    $_SESSION['start_time'] = time();
                    header("Location: ../index.php");
                    exit();
                } else {
                    // Password Salah
                    echo "<script>alert('Login Gagal: Password Salah!'); window.location.href='../view/login.php'; </script>";
                    exit();
                }
            } else {
                // Username tidak ditemukan
                echo "<script>alert('Login Gagal: Username Tidak Ditemukan!'); window.location.href='../view/login.php'; </script>";
                exit();
            }
        } catch(mysqli_sql_exception $e){
            echo "Error: " . $e->getMessage();
        }
    }
?>