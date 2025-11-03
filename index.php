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
    die("<p class='no-data'>Koneksi gagal: " . $conn->connect_error . "</p>");
}

// Query untuk mengambil data dari tabel
$sql = "SELECT * FROM data_kecamatan";
$result = $conn->query($sql);

// Query untuk mengambil data untuk peta
$result_for_map = $conn->query("SELECT kecamatan, longitude, latitude FROM data_kecamatan");
$locations = [];
if ($result_for_map->num_rows > 0) {
    while($row_map = $result_for_map->fetch_assoc()) {
        $locations[] = $row_map;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kecamatan Wilayah Sleman</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            flex-direction: column;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .container {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 15px;
            border: 1px solid #000;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.1);
            width: 90%;
            max-width: 800px;
            color: #000;
            margin-bottom: 30px;
        }

        #map {
            height: 400px;
            width: 90%;
            max-width: 800px;
            margin-bottom: 30px;
            border-radius: 15px;
            border: 1px solid #000;
        }

        h2 {
            text-align: center;
            color: #000;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            color: #333;
            background: rgba(255, 255, 255, 0.85);
            border-radius: 10px;
            overflow: hidden;
            perspective: 1000px;
        }

        tr {
            transform-style: preserve-3d;
        }

        tr.row-fly-out {
            transform: rotateY(180deg) scale(0.2);
            opacity: 0;
            transition: transform 1s ease-in-out, opacity 0.7s ease-in-out;
        }

        tbody.fade-others tr:not(.row-fly-out) {
            opacity: 0;
            transition: opacity 0.3s ease-out;
        }

        th,
        td {
            padding: 12px 15px;
            text-align: center;
        }

        th {
            background: #444;
            color: #fff;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        tr:hover {
            background: #ddd;
        }

        .input-link {
            display: inline-block;
            background: #444;
            color: #fff;
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            margin-bottom: 25px;
            border: 1px solid #000;
        }

        .input-link:hover {
            background: #000;
        }

        .no-data {
            text-align: center;
            color: #000;
            font-weight: bold;
        }

        .notification {
            background-color: #4CAF50;
            color: white;
            padding: 15px;
            text-align: center;
            margin-bottom: 20px;
            border-radius: 5px;
        }


    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

</head>

<body>
    <?php
    if (isset($_GET['status']) && $_GET['status'] == 'sukses') {
        echo '<p class="notification">Berhasil menyimpan data</p>';
    } else if (isset($_GET['status']) && $_GET['status'] == 'sukses_hapus') {
        echo '<p class="notification">Data berhasil dihapus</p>';
    } else if (isset($_GET['status']) && $_GET['status'] == 'sukses_update') {
        echo '<p class="notification">Data berhasil diperbarui</p>';
    }
    ?>
    <h1>WEB GIS Kabupaten Sleman</h1>
    <div id="map"></div>
    <div class="container">
        <a href="input/index.html" class="input-link">+ Tambah Data Baru</a>

        <?php
        if ($result->num_rows > 0) {
            echo '
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kecamatan</th>
                        <th>Luas</th>
                        <th>Jumlah Penduduk</th>
                        <th>Longitude</th>
                        <th>Latitude</th>
                        <th colspan="2">Aksi</th>
                    </tr>
                </thead>
                <tbody>';
            
            while ($row = $result->fetch_assoc()) {
                echo '
                    <tr>
                        <td>' . $row["id"] . '</td>
                        <td>' . $row["kecamatan"] . '</td>
                        <td>' . $row["luas"] . '</td>
                        <td>' . $row["jumlah_penduduk"] . '</td>
                        <td>' . $row["longitude"] . '</td>
                        <td>' . $row["latitude"] . '</td>
                        <td><a href="input/hapus.php?id=' . $row["id"] . '">Hapus</a></td>
                        <td><a href="input/edit.php?id=' . $row["id"] . '" class="edit-link">Edit</a></td>
                    </tr>';
            }

            echo '
                </tbody>
            </table>';
        } else {
            echo "<p class='no-data'>Tidak ada data untuk ditampilkan.</p>";
        }

        $conn->close();
        ?>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', (event) => {
            const notification = document.querySelector('.notification');
            if (notification) {
                setTimeout(() => {
                    notification.style.display = 'none';
                }, 5000);
            }

            const locations = <?php echo json_encode($locations); ?>;

            if (locations.length > 0) {
                const map = L.map('map').setView([locations[0].latitude, locations[0].longitude], 11);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(map);

                locations.forEach(loc => {
                    L.marker([loc.latitude, loc.longitude]).addTo(map)
                        .bindPopup(loc.kecamatan);
                });
            } else {
                document.getElementById('map').style.display = 'none';
            }

            const editLinks = document.querySelectorAll('.edit-link');
            editLinks.forEach(link => {
                link.addEventListener('click', function(event) {
                    event.preventDefault();
                    const href = this.getAttribute('href');
                    const row = this.closest('tr');
                    const tbody = this.closest('tbody');

                    row.classList.add('row-fly-out');
                    tbody.classList.add('fade-others');

                    setTimeout(() => {
                        window.location.href = href;
                    }, 1000);
                });
            });
        });
    </script>
</body>

</html>
