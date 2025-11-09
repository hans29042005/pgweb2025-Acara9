<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Kecamatan</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        body {
            margin: 0;
            padding: 0;
        }
        #map {
            width: 100%;
            height: 100vh; /* Peta memenuhi seluruh halaman */
        }
    </style>
</head>
<body>
    <?php
    // 🔹 Koneksi ke database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "acara_8";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    // 🔹 Ambil data dari tabel
    $sql = "SELECT * FROM data_kecamatan";
    $result = $conn->query($sql);

    $markers = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $markers[] = $row;
        }
    }
    $conn->close();
    ?>

    <div id="map"></div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="">
    </script>

    <script>
        // 🔹 Inisialisasi peta (tanpa koordinat fix)
        var map = L.map("map");

        // 🔹 Tambahkan basemap
        var basemap = L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        }).addTo(map);

        // 🔹 Data dari PHP
        var data = <?php echo json_encode($markers); ?>;

        var markerList = []; // untuk menyimpan semua posisi marker

        // 🔹 Tambahkan marker ke peta
        data.forEach(function(item) {
            if (item.latitude && item.longitude) {
                var marker = L.marker([item.latitude, item.longitude])
                    .addTo(map)
                    .bindPopup(
                        "<b>Kecamatan: " + item.kecamatan + "</b><br>" +
                        "Longitude: " + item.longitude + "<br>" +
                        "Latitude: " + item.latitude + "<br>" +
                        "Luas: " + item.luas + " km²<br>" +
                        "Jumlah Penduduk: " + Number(item.jumlah_penduduk).toLocaleString() + " jiwa"
                    );
                markerList.push([item.latitude, item.longitude]);
            }
        });

        // 🔹 Sesuaikan tampilan peta agar semua marker terlihat
        if (markerList.length > 0) {
            var bounds = L.latLngBounds(markerList);
            map.fitBounds(bounds, { padding: [50, 50] });
        } else {
            // fallback: jika tidak ada data
            map.setView([-7.8, 110.3], 10);
        }
    </script>
</body>
</html>
