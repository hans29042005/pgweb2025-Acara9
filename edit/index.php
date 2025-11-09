<!DOCTYPE html>
<html>
<body>
<h2>Form Edit</h2>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "acara_8";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Cek apakah form disubmit (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $kecamatan = $_POST['kecamatan'];
    $longitude = $_POST['longitude'];
    $latitude = $_POST['latitude'];
    $luas = $_POST['luas'];
    $jumlah_penduduk = $_POST['jumlah_penduduk'];

    $sql = "UPDATE data_kecamatan 
            SET kecamatan='$kecamatan', longitude='$longitude', latitude='$latitude', 
                luas='$luas', jumlah_penduduk='$jumlah_penduduk'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Data berhasil diperbarui. <a href='index.php'>Kembali ke tabel</a>";
    } else {
        echo "Error saat memperbarui data: " . $conn->error;
    }
} 
// Jika bukan POST, berarti akses awal untuk edit
else if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM data_kecamatan WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<form action='' onsubmit='return validateForm()' method='post'>";;
        while ($row = $result->fetch_assoc()) {
            echo "<input type='hidden' name='id' value='".$row['id']."'><br>";
            echo "<label for='kecamatan'>Kecamatan:</label><br>";
            echo "<input type='text' id='kec' name='kecamatan' value='".$row['kecamatan']."'><br>";
            echo "<label for='longitude'>Longitude:</label><br>";
            echo "<input type='text' id='long' name='longitude' value='".$row['longitude']."'><br>";
            echo "<label for='latitude'>Latitude:</label><br>";
            echo "<input type='text' id='lat' name='latitude' value='".$row['latitude']."'><br>";
            echo "<label for='luas'>Luas:</label><br>";
            echo "<input type='text' id='luas' name='luas' value='".$row['luas']."'><br>";
            echo "<label for='jumlah_penduduk'>Jumlah Penduduk:</label><br>";
            echo "<input type='text' id='jml_pddk' name='jumlah_penduduk' value='".$row['jumlah_penduduk']."'><br><br>";
        }
        echo "<input type='submit' value='Simpan'>";
        echo "</form>";
    } else {
        echo "Data tidak ditemukan.";
    }
} else {
    echo "Parameter ID tidak diberikan.";
}

$conn->close();
?>

<p id="informasi" style="color:red;"></p>

<script>
function validateForm() {
    let luas = document.getElementById("luas").value;
    let text = "";
    if (isNaN(luas) || luas < 1) {
        text = "Data luas harus angka dan tidak boleh bernilai negatif";
        document.getElementById("informasi").innerHTML = text;
        return false; // mencegah submit
    }
    return true; // jika valid
}
</script>

</body>
</html>
