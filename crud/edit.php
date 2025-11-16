<?php 
    include "../connection.php";
    session_start();
    $timeout_duration = 600; // durasi timeout dalam detik
    if(!isset($_SESSION['nama_lengkap'])){
        echo "<script>alert('Anda Belum Login!'); window.location.href='../view/login.php';</script>";
        exit();
    }
    if(isset($_SESSION['start_time']) && (time() - $_SESSION['start_time']) > $timeout_duration){
        session_unset();
        session_destroy();
        echo "<script>alert('Sesi Anda Telah Berakhir. Silakan Login Kembali.'); window.location.href='../view/login.php';</script>";
        exit();
    }
    $_SESSION['start_time'] = time();

    if(!$connection){
        die("Koneksi gagal: " . mysqli_connect_error());
    }

    if(!isset($_GET['id_film'])){
       die("ID Film Tidak Ditemukan.");
    }

    $id = $_GET['id_film'];

    // Ambil data film berdasarkan ID
    $sql = "SELECT * FROM film where id_film = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        die("Data Film Tidak Ditemukan.");
    }

    $data = $result->fetch_assoc();
    $stmt->close();
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Film</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
      <nav class="navbar bg-dark text-white p-3 d-flex justify-content-between">
        <div class="container d-flex justify-content-between align-items-center">
            <h4 class="fw-bold">Edit Film</h4>
        </div>
        <div class="container d-flex justify-content-between align-items-center">
            <p>Perbarui Informasi Film</p>
        </div>
    </nav>
    <div class="container mt-4">
        <form action="update.php" method="post">
            <table class="table">
                <!-- ID Film-->
                    <label class="form-label">ID Film</label>
                    <input type="text" class="form-control mb-3" value="<?php echo htmlspecialchars($data['id_film'])?>" name="id_film" readonly>
                <!-- Judul Film -->
                    <label class="form-label">Judul Film</label>
                    <input type="text" class="form-control mb-3" value="<?php echo htmlspecialchars($data['judul_film']) ?>" name="judul" required>
                <!-- Sutradara -->
                    <label class="form-label">Sutradara</label>
                    <input type="text" class="form-control mb-3" value="<?php echo htmlspecialchars($data['sutradara']) ?>" name="sutradara" required>
                <!-- Harga Tiket -->
                    <label class="form-label">Harga Tiket (Rp)</label>
                    <input type="number" class="form-control" value="<?php echo htmlspecialchars($data['harga_tiket'])?>" name="harga_tiket" required>
            </table>
            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-success">Perbarui</button>
                <a href="../index.php" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>