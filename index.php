<?php 
    include "connection.php";
    session_start();
    // Cek apakah user sudah login
    $timeout_duration = 600; // durasi timeout dalam detik
    if(!isset($_SESSION['nama_lengkap'])){
        echo "<script>alert('Anda Belum Login!'); window.location.href='view/login.php';</script>";
        exit();
    }
    // Cek Timeout Session
    if(isset($_SESSION['start_time']) && (time() - $_SESSION['start_time']) > $timeout_duration){
        session_unset();
        session_destroy();
        echo "<script>alert('Sesi Anda Telah Berakhir. Silakan Login Kembali.'); window.location.href='view/login.php';</script>";
        exit();
    }
    $_SESSION['start_time'] = time();
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Main Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
  <body>
    <nav class="navbar bg-dark text-white p-3 d-flex justify-content-between">
        <div class="container d-flex justify-content-between align-items-center">
            <h4 class="fw-bold">Manajemen Film Bioskop</h4>
        </div>
        <div class="container d-flex justify-content-between align-items-center">
            <p>Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama_lengkap']);?> | <a href="logout.php" class="link-light link-offset-2 link-underline-opacity-25 link-underline-opacity-100">Logout</a></p>
        </div>
    </nav>

    <!-- Main Page -->
    <div class="container mt-4">
        <a href="crud/tambah_film.php" class="btn btn-success">Tambah Film</a>
        <?php 
            // Query untuk mengambil semua data film
            $sql = "SELECT * FROM film";
            $result = $connection->query($sql);
            $totalHarga = 0;

            if($result && $result->num_rows > 0){
                echo '<table class="table mt-3 table-bordered border-light">';
                    echo '<thead  class="table-dark">';
                        echo '<tr>';
                            echo '<th>ID</th>';
                            echo '<th>Judul Film</th>';
                            echo '<th>Sutradara</th>';
                            echo '<th>Harga Tiket</th>';
                            echo '<th>Aksi</th>';
                        echo '</tr>';
                    echo '</thead>'; 
                    echo '<tbody class="table table-secondary">';
                    while($row = $result->fetch_assoc()){
                        $totalHarga += $row['harga_tiket'];
                        echo '<tr>';
                            echo '<td>'.htmlspecialchars($row['id_film']).'</td>';
                            echo '<td>'.htmlspecialchars($row['judul_film']).'</td>';
                            echo '<td>'.htmlspecialchars($row['sutradara']).'</td>';
                            echo '<td>Rp '.number_format($row['harga_tiket'], 0, ",", ".").'</td>';
                            echo '<td> 
                                <a class= "link-offset-2 link-underline link-underline-opacity-0" href="crud/edit.php?id_film='.$row['id_film'].'">Edit</a> 
                                | 
                                <a class= "link-offset-2 link-underline link-underline-opacity-0 text-danger" href="crud/hapus.php?id_film='.$row['id_film'].'" onclick="return confirm(\'Apakah Anda yakin ingin menghapus film ini?\')">Hapus</a>
                                </td>' ;
                        echo '</tr>';
                    }
                    echo '</tbody>';
                    // Total Harga Tiket
                    echo '<tfoot>';
                        echo '<tr  class="table table-secondary">';
                            echo '<td colspan="3" class="fw-bold">Total Harga Tiket</td>';
                            echo '<td colspan="2">Rp '.number_format($totalHarga, 0, ",", ".").'</td>';
                        echo '</tr>';
                    echo '</tfoot>';
                echo '</table>';         
            } else {
                echo '<table class="table mt-3 table-bordered border-light">'; 
                    echo '<thead  class="table-dark">';
                        echo '<tr>';
                            echo '<th>ID</th>';
                            echo '<th>Judul Film</th>';
                            echo '<th>Sutradara</th>';
                            echo '<th>Harga Tiket</th>';
                            echo '<th>Aksi</th>';
                        echo '</tr>';
                    echo '</thead>';
                    echo '<tbody class="table table-secondary">';
                        echo '<tr><td colspan="5" class="text-center">Tidak ada data film.</td></tr>';
                    echo '</tbody>';
                echo '</table>';
            }
        ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>