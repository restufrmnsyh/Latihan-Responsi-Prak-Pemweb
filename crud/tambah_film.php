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

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Film</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
      <nav class="navbar bg-dark text-white p-3 d-flex justify-content-between">
        <div class="container d-flex justify-content-between align-items-center">
            <h4 class="fw-bold">Tambah Film</h4>
        </div>
        <div class="container d-flex justify-content-between align-items-center">
            <p>Isi Form Untuk Menambahkan Film</p>
        </div>
    </nav>
    <div class="container mt-4">
        <form action="create.php" method="post">
            <table class="table">
                <!-- Judul -->
                    <label class="form-label">Judul Film</label>
                    <input type="text" class="form-control mb-3" name="judul" required>
                <!-- Sutradara -->
                    <label class="form-label">Sutradara</label>
                    <input type="text" class="form-control mb-3" name="sutradara" required>
                <!-- Harga Tiket -->
                    <label class="form-label">Harga Tiket (Rp)</label>
                    <input type="number" class="form-control" name="harga_tiket" required>
            </table>
            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="../index.php" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>