<?php
    // Digunakan untuk mengambil nilai input dari form yang dikirim melalui metode POST
    $kecamatan = $_POST['kecamatan'];
    $luas = $_POST['luas'];
    $longitude = $_POST['longitude'];
    $latitude = $_POST['latitude'];
    $jumlah_penduduk = $_POST['jumlah_penduduk'];

    // Digunakan untuk menyimpan konfigurasi koneksi ke database MySQL
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "acara_8";

    // Digunakan untuk membuat koneksi ke database MySQL
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Digunakan untuk mengecek apakah koneksi ke database berhasil atau gagal
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Digunakan untuk menambahkan (insert) data baru ke dalam tabel data_kecamatan
    $sql = "INSERT INTO data_kecamatan (kecamatan, luas, longitude, latitude, jumlah_penduduk)
    VALUES ('$kecamatan', $luas, $longitude, $latitude, $jumlah_penduduk)";

    // Digunakan untuk mengeksekusi query dan menampilkan pesan apakah proses insert berhasil atau gagal
    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } 
    else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Digunakan untuk menutup koneksi ke database setelah proses selesai
    $conn->close();

    // Digunakan untuk mengarahkan pengguna kembali ke halaman index setelah input (opsional)
    //header("Location: index.html");
    //exit;
?>
