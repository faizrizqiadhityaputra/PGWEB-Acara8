<?php
// Konfigurasi koneksi database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "acara_8_pgweb";

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Mengambil data dari form
$id = $_POST['id'];
$kecamatan = $_POST['kecamatan'];
$luas = $_POST['luas'];
$jumlah_penduduk = $_POST['jumlah_penduduk'];
$longitude = $_POST['longitude'];
$latitude = $_POST['latitude'];

// Query untuk update data
$sql = "UPDATE data_kecamatan SET 
    kecamatan='$kecamatan', 
    luas='$luas', 
    jumlah_penduduk='$jumlah_penduduk', 
    longitude='$longitude', 
    latitude='$latitude' 
    WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: ../index.php?status=sukses_update");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>