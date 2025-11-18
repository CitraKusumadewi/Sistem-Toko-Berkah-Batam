<?php
session_start();
require 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];


$sql = "SELECT * FROM pengguna WHERE username = ? AND password = ? AND status = 'aktif'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    $_SESSION['id_pengguna'] = $user['id_pengguna'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['role'] = $user['role'];

    if ($user['role'] === 'admin') {
        header("Location: dashboard_admin.php");
    } else {
        header("Location: dashboard_user.php");
    }
} else {
    header("Location: login.php?pesan=Login gagal. Cek username/password.");
}
