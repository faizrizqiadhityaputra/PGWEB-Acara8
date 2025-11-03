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

// Mengambil id dari URL
$id = $_GET['id'];

// Query untuk menghapus data
$sql = "DELETE FROM data_kecamatan WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: ../index.php?status=sukses_hapus");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>