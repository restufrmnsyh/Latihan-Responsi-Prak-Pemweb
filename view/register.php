<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6">
                <img src="../view/film.jpg" class="w-100 h-100 object-fit-cover" alt="film">
            </div>
            <div class="col-md-6">
                <h2 class="text-primary-emphasis fw-bold">Register</h2>
                <p class="text-body-secondary">Isi Semua Data dengan Benar</p>
                <form action="../controller/register_controller.php" method="post">
                <table class="table">
                    <!-- Nama Lengkap -->
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control mb-3" name="fullname" placeholder="Nama Lengkap" required>
                    <!-- Username -->
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control mb-3" name="username" placeholder="Username" required>
                    <!-- Password -->
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control mb-3" name="password" placeholder="Password" required>
                    <!-- Konfirmasi Password -->
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control mb-3" name="confirm" placeholder="Konfirmasi Password" required>
                </table>
                <div class="d-flex gap-3">
                    <button type="submit" class="btn btn-dark">Register</button>
                    <a href="../index.php" class="btn btn-secondary">Kembali</a>
                </div>
                <p class="text-body-secondary mt-3 mb-0">Sudah Punya Akun? <a href="login.php" class="text-primary-emphasis link-underline link-underline-opacity-0">Login Disini</a></p>
                </form>
            </div>
        </div>
    </div>  
  

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>