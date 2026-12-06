<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>WebGIS - Input Data Spasial</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #map { height: calc(100vh - 56px); width: 100%; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-dark px-3">
        <span class="navbar-brand mb-0 h1">WebGIS Kabupaten Merauke</span>
        <div class="d-flex align-items-center text-white">
            <span class="me-3">Halo, <?= htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php" class="btn btn-sm btn-outline-light">Logout</a>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Form Input Data -->
            <div class="col-md-4 p-3 bg-light border-end" style="height: calc(100vh - 56px); overflow-y: auto;">
                <h5>Tambah Data Lokasi</h5>
                <p class="text-muted small">Klik pada peta untuk mengambil koordinat otomatis.</p>
                
                <?php if (isset($_GET['status']) && $_GET['status'] == 'sukses'): ?>
                    <div class="alert alert-success py-2">Data berhasil disimpan!</div>
                <?php endif; ?>

                <form action="simpan_data.php" method="POST">
                    <div class="mb-2">
                        <label class="form-label">Nama Lokasi / Objek</label>
                        <input type="text" name="nama_tempat" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="Fasilitas Umum">Fasilitas Umum</option>
                            <option value="Kesehatan">Kesehatan</option>
                            <option value="Pendidikan">Pendidikan</option>
                            <option value="Titik Sampah / Lingkungan">Titik Sampah / Lingkungan</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-2">
                            <label class="form-label">Latitude</label>
                            <input type="text" id="lat" name="latitude" class="form-control" readonly required>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label">Longitude</label>
                            <input type="text" id="lng" name="longitude" class="form-control" readonly required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Simpan ke Peta</button>
                </form>
            </div>

            <!-- Area Peta -->
            <div class="col-md-8 p-0">
                <div id="map"></div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Inisialisasi peta berpusat di Merauke
        const map = L.map('map').setView([-8.4932, 140.4018], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        let tempMarker;

        // Ambil koordinat saat peta diklik
        map.on('click', function(e) {
            const lat = e.latlng.lat.toFixed(6);
            const lng = e.latlng.lng.toFixed(6);

            document.getElementById('lat').value = lat;
            document.getElementById('lng').value = lng;

            if (tempMarker) {
                map.removeLayer(tempMarker);
            }
            tempMarker = L.marker([lat, lng]).addTo(map)
                .bindPopup("Titik dipilih: " + lat + ", " + lng).openPopup();
        });

        // Muat data tersimpan dari database (GeoJSON)
        fetch('get_data.php')
            .then(res => res.json())
            .then(data => {
                L.geoJSON(data, {
                    onEachFeature: function(feature, layer) {
                        const p = feature.properties;
                        layer.bindPopup(`
                            <b>${p.nama_tempat}</b><br>
                            Kategori: ${p.kategori}<br>
                            ${p.keterangan}
                        `);
                    }
                }).addTo(map);
            });
    </script>
</body>
</html>
