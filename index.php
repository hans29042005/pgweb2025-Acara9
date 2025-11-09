<?php
// 🔹 Koneksi ke database
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "acara_8";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// 🔹 Jika form dikirim, simpan data ke database
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kecamatan = $_POST['kecamatan'];
    $luas = $_POST['luas'];
    $longitude = $_POST['longitude'];
    $latitude = $_POST['latitude'];
    $jumlah_penduduk = $_POST['jumlah_penduduk'];

    $sql = "INSERT INTO data_kecamatan (kecamatan, luas, longitude, latitude, jumlah_penduduk)
            VALUES ('$kecamatan', '$luas', '$longitude', '$latitude', '$jumlah_penduduk')";

    if ($conn->query($sql) === TRUE) {
        // Simpan koordinat terbaru ke session
        $_SESSION['last_lat'] = $latitude;
        $_SESSION['last_lng'] = $longitude;

        // Reload halaman agar data & peta diperbarui
        echo "<script>window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}

// 🔹 Ambil semua data dari tabel
$sql = "SELECT * FROM data_kecamatan";
$result = $conn->query($sql);
$markers = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $markers[] = $row;
    }
}

// 🔹 Ambil koordinat terakhir dari session (jika ada)
$last_lat = isset($_SESSION['last_lat']) ? $_SESSION['last_lat'] : null;
$last_lng = isset($_SESSION['last_lng']) ? $_SESSION['last_lng'] : null;

// 🔹 Hapus session setelah dipakai (biar tidak terus fokus ke titik itu)
unset($_SESSION['last_lat']);
unset($_SESSION['last_lng']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web GIS Kabupaten Sleman</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f8fafc;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        form {
            background: #f2f2f2;
            padding: 15px;
            border-radius: 10px;
            width: 350px;
            margin: auto;
        }
        label { font-weight: bold; }
        input {
            width: 100%;
            padding: 6px;
            margin: 5px 0 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type="submit"] {
            background-color: #1e88e5;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        input[type="submit"]:hover {
            background-color: #1565c0;
        }
        #map {
            width: 100%;
            height: 500px;
            margin-top: 25px;
            border-radius: 10px;
        }
        table {
            margin-top: 30px;
            border-collapse: collapse;
            width: 100%;
            background-color: white;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #1e88e5;
            color: white;
        }
        .aksi a {
            padding: 5px 8px;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }
        .edit { background-color: #4CAF50; }
        .delete { background-color: #f44336; }
    </style>
</head>
<body>

<h1>🌍 Web GIS Kabupaten Sleman</h1>

<h2>📝 Form Input Data Kecamatan</h2>

<form action="" method="POST" onsubmit="return validateForm(event)">
    <label for="kecamatan">Kecamatan:</label>
    <input type="text" id="kecamatan" name="kecamatan" required>

    <label for="luas">Luas (km²):</label>
    <input type="number" id="luas" name="luas" step="0.01" min="0" required>

    <label for="longitude">Longitude:</label>
    <input type="number" id="longitude" name="longitude" step="0.000001" required>

    <label for="latitude">Latitude:</label>
    <input type="number" id="latitude" name="latitude" step="0.000001" required>

    <label for="jumlah_penduduk">Jumlah Penduduk:</label>
    <input type="number" id="jumlah_penduduk" name="jumlah_penduduk" min="0" required>

    <input type="submit" value="Simpan Data">
    <p id="informasi" style="color:red;"></p>
</form>

<div id="map"></div>

<h2>📊 Data Kecamatan Sleman</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Kecamatan</th>
        <th>Longitude</th>
        <th>Latitude</th>
        <th>Luas (km²)</th>
        <th>Jumlah Penduduk</th>
        <th>Aksi</th>
    </tr>
    <?php foreach ($markers as $row): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['kecamatan']) ?></td>
        <td><?= $row['longitude'] ?></td>
        <td><?= $row['latitude'] ?></td>
        <td><?= $row['luas'] ?></td>
        <td><?= $row['jumlah_penduduk'] ?></td>
        <td class="aksi">
            <a href="edit/index.php?id=<?= $row['id'] ?>" class="edit">Edit</a>
            <a href="delete.php?id=<?= $row['id'] ?>" class="delete" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
function validateForm(event) {
    let luas = parseFloat(document.getElementById("luas").value);
    let longitude = parseFloat(document.getElementById("longitude").value);
    let latitude = parseFloat(document.getElementById("latitude").value);
    let penduduk = parseInt(document.getElementById("jumlah_penduduk").value);
    let info = "";

    if (isNaN(luas) || luas <= 0) info = "Luas harus angka positif!";
    else if (longitude < -180 || longitude > 180) info = "Longitude harus -180 s.d. 180!";
    else if (latitude < -90 || latitude > 90) info = "Latitude harus -90 s.d. 90!";
    else if (isNaN(penduduk) || penduduk < 0) info = "Jumlah penduduk tidak boleh negatif!";

    if (info !== "") {
        document.getElementById("informasi").innerHTML = info;
        event.preventDefault();
        return false;
    }
    return true;
}

// 🔹 Data dari PHP
var data = <?php echo json_encode($markers); ?>;
var lastLat = <?php echo $last_lat ? $last_lat : 'null'; ?>;
var lastLng = <?php echo $last_lng ? $last_lng : 'null'; ?>;

// 🔹 Inisialisasi peta
var map = L.map('map');
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// 🔹 Tambahkan semua marker
var bounds = [];
data.forEach(function(item) {
    if (item.latitude && item.longitude) {
        var marker = L.marker([item.latitude, item.longitude]).addTo(map);
        marker.bindPopup(
            "<b>Kecamatan: " + item.kecamatan + "</b><br>" +
            "Luas: " + item.luas + " km²<br>" +
            "Penduduk: " + item.jumlah_penduduk
        );
        bounds.push([item.latitude, item.longitude]);
    }
});

// 🔹 Fokus ke titik terbaru jika ada
if (lastLat && lastLng) {
    map.setView([lastLat, lastLng], 14);
    L.popup()
        .setLatLng([lastLat, lastLng])
        .setContent("<b>Titik terbaru berhasil ditambahkan!</b>")
        .openOn(map);
} else if (bounds.length > 0) {
    map.fitBounds(bounds);
} else {
    map.setView([-7.72, 110.36], 11); // pusat Sleman
}
</script>

</body>
</html>
<?php $conn->close(); ?>
