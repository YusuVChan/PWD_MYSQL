<?php
require_once "auth.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Buat Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="form-card">
        
        <div class="form-group">
        <h1>Form Buat Admin</h1>

            <?php if (isset($_GET["status"]) && $_GET["status"] === "sukses") { ?>
            <section class="alert-wrapper" aria-label="Notifikasi status">
                <input type="checkbox" id="tutup-alert" class="alert-checkbox">
                <div class="alert-sukses">
                <div class="alert-konten">
                    <span class="alert-ikon">&#10004;</span>
                    <div>
                    <strong>Berhasil!</strong>
                    <span>Data admin baru telah berhasil disimpan ke database.</span>
                    </div>
                </div>
                <label for="tutup-alert" class="alert-tutup" title="Tutup notifikasi">&times;</label>
                </div>
            </section>
            <?php } ?>

        <form action="buat_admin.php" method="post">
            <label for="username">Username:</label>
            <input  type="text" 
                    name="username" 
                    id="username" 
                    class="form-control"
                    placeholder="Masukan Username" 
                    required><br><br>

            <label for="password">Password:</label>
            <input  type="password" 
                    name="password" 
                    id="password" 
                    class="form-control" 
                    placeholder="Masukan Password" 
                    required><br><br>

            <label for="nama_lengkap">Nama Lengkap:</label>
            <input  type="text" 
                    name="nama_lengkap" 
                    id="nama_lengkap" 
                    class="form-control" 
                    placeholder="Masukan Nama Lengkap" 
                    required><br><br>

            <button type="submit" name="buat_admin" class="btn-submit"> Buat Admin </button>
        </form>
        <form action="dashboard.php" method="POST">
            <button type="submit" class="btn-submit">Kembali ke Dashboard</button>
        </form>
        </div>
    </main> 
</body>
</html>