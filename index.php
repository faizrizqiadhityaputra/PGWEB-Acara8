<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kecamatan</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
     crossorigin=""/>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-image: linear-gradient(to top, #a18cd1 0%, #fbc2eb 100%);
            color: #333;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
        }

        h1 {
            text-align: center;
            color: #fff;
            margin-bottom: 30px;
            font-weight: 600;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .input-link {
            display: inline-block;
            margin-bottom: 20px;
            padding: 12px 25px;
            background: rgba(255, 255, 255, 0.5);
            color: #333;
            text-decoration: none;
            border-radius: 25px;
            font-size: 16px;
            transition: all 0.3s;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        .input-link:hover {
            background: rgba(255, 255, 255, 0.8);
            transform: translateY(-2px);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            color: #333;
        }

        thead {
            background: rgba(255, 255, 255, 0.3);
            color: #333;
        }

        th {
            font-weight: 600;
            font-size: 18px;
        }

        tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .no-data {
            text-align: center;
            font-size: 18px;
            color: #fff;
            margin-top: 30px;
        }
        #map {
            height: 500px;
            margin-top: 30px;
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1>Data Kecamatan</h1>

        <?php
        // Koneksi ke database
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

        // Query untuk mengambil data
        $sql = "SELECT * FROM data_kecamatan";
        $result = $conn->query($sql);

        $locations = [];

        echo "<a href='input/index.html' class='input-link'>Input Data Baru</a>";

        // Jika ada data
        if ($result->num_rows > 0) {
            echo "<table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Kecamatan</th>
                    <th>Luas</th>
                    <th>Jumlah Penduduk</th>
                    <th>Longitude</th>
                    <th>Latitude</th>
                </tr>
            </thead>
            <tbody>";

            // Menampilkan tiap baris data
            while ($row = $result->fetch_assoc()) {
                $locations[] = $row;
                echo "<tr>
                    <td>" . $row["id"] . "</td>
                    <td>" . $row["kecamatan"] . "</td>
                    <td>" . $row["luas"] . "</td>
                    <td>" . $row["jumlah_penduduk"] . "</td>
                    <td>" . $row["longitude"] . "</td>
                    <td>" . $row["latitude"] . "</td>
                </tr>";
            }

            echo "</tbody></table>";
        } else {
            echo "<p class='no-data'>Tidak ada data untuk ditampilkan.</p>";
        }

        // Tutup koneksi
        $conn->close();
        ?>

        <div id="map"></div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
     crossorigin=""></script>
    <script>
        var map = L.map('map').setView([-7.7956, 110.3695], 10); // Center map on Yogyakarta

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        var locations = <?php echo json_encode($locations); ?>;

        locations.forEach(function(location) {
            if (location.latitude && location.longitude) {
                var marker = L.marker([location.latitude, location.longitude]).addTo(map);
                marker.bindPopup("<b>" + location.kecamatan + "</b><br>Luas: " + location.luas + "<br>Jumlah Penduduk: " + location.jumlah_penduduk);
            }
        });
    </script>
</body>
</html>