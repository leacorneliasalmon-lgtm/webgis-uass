<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['login'])) {
    http_response_code(403);
    exit;
}

header('Content-Type: application/json');
$result = mysqli_query($conn, "SELECT * FROM lokasi");

$features = [];
while ($row = mysqli_fetch_assoc($result)) {
    $features[] = [
        "type" => "Feature",
        "geometry" => [
            "type" => "Point",
            "coordinates" => [(float)$row['longitude'], (float)$row['latitude']]
        ],
        "properties" => [
            "id" => $row['id'],
            "nama_tempat" => $row['nama_tempat'],
            "kategori" => $row['kategori'],
            "keterangan" => $row['keterangan']
        ]
    ];
}

echo json_encode([
    "type" => "FeatureCollection",
    "features" => $features
]);
?>
