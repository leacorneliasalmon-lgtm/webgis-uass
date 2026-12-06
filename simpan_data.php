<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = mysqli_real_escape_string($conn, $_POST['nama_tempat']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $latitude  = floatval($_POST['latitude']);
    $longitude = floatval($_POST['longitude']);

    $query = "INSERT INTO lokasi (nama_tempat, kategori, keterangan, latitude, longitude) 
              VALUES ('$nama', '$kategori', '$keterangan', '$latitude', '$longitude')";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php?status=sukses");
    } else {
        echo "Gagal menyimpan: " . mysqli_error($conn);
    }
}
?>
