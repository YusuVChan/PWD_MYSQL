<?php
require_once "koneksi.php";
require_once "auth.php";

if (isset($_POST['buat_admin'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');

    if ($username === '' || $password === '' || $nama_lengkap === '') {
        echo "Semua field wajib diisi.";
        exit();
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $nama_lengkap);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: form_buat_admin.php?status=sukses");
        exit();
    } else {
        echo "Gagal: " . htmlspecialchars(mysqli_stmt_error($stmt));
    }

    mysqli_stmt_close($stmt);
}

/* ini kemarin praktikum
$username = "admin";
$password = "admin123";
$nama_lengkap = "Administrator";

$hash = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO users (username, password, nama_lengkap) VALUES ( ? , ? , ? )";

$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param($stmt, "sss", $username, $hash , $nama_lengkap);

if (mysqli_stmt_execute($stmt)){
    echo "User '" . htmlspecialchars($username) . "' berhasil dibuat";
} else {
    echo "Gagal: " . htmlspecialchars(mysqli_stmt_error($stmt));
}


*/

?>