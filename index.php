<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Spasial - Acara 8</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <style>
        /* --- Pengaturan Dasar (Mode Terang/Default) --- */
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            width: 100%;
            font-family: 'Segoe UI', 'Roboto', 'Arial', sans-serif;
            background-color: #f4f4f4; 
            color: #333; 
            overflow: hidden; 
            transition: background-color 0.3s, color 0.3s;
        }

        #map {
            position: fixed; 
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 1;
        }

        .content-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 2; 
            overflow-y: auto; 
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 20px;
            box-sizing: border-box; 
        }

        /* --- Judul Utama (Mode Terang) --- */
        h1.main-title {
            font-size: 2.8em;
            color: #007BFF; 
            text-shadow: 0 0 8px rgba(0,123,255,0.7), 0 0 3px #fff;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
            margin-top: 40px; /* Beri ruang dari switch */
            font-weight: 600;
        }

        /* --- Tabel (Mode Terang) --- */
        table {
            border-collapse: collapse;
            width: 80%;
            max-width: 1100px;
            margin: 20px 0;
            background-color: rgba(255, 255, 255, 0.85); 
            border: 1px solid rgba(0, 123, 255, 0.3);
            box-shadow: 0 0 20px rgba(0, 123, 255, 0.2); 
            border-radius: 8px;
            overflow: hidden; 
            transition: background-color 0.3s, border-color 0.3s, box-shadow 0.3s;
        }
        th, td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid rgba(0, 123, 255, 0.2); 
        }
        th {
            background-color: rgba(0, 123, 255, 0.1);
            color: #007BFF;
            text-transform: uppercase;
            font-size: 0.9em;
            letter-spacing: 1px;
        }
        tr:last-child td {
            border-bottom: none;
        }
        tr:hover {
            background-color: rgba(0, 123, 255, 0.05); 
            transition: background-color 0.3s;
        }

        /* --- Tombol/Link (Mode Terang) --- */
        a {
            display: inline-block;
            padding: 12px 25px;
            margin-bottom: 25px;
            background-color: transparent;
            border: 2px solid #007BFF;
            color: #007BFF;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s ease;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-shadow: 0 0 5px rgba(0,123,255,0.5);
        }
        a:hover {
            background-color: #007BFF;
            color: #ffffff;
            box-shadow: 0 0 15px #007BFF;
        }

        /* --- Scrollbar (Mode Terang) --- */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.1); 
        }
        ::-webkit-scrollbar-thumb {
            background: #007BFF;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #0056b3;
        }

        /* --- BARU: CSS UNTUK MODE SWITCH --- */
        .theme-switch-wrapper {
            position: absolute;
            top: 20px;
            right: 40px;
            z-index: 10;
            display: flex;
            align-items: center;
        }
        .theme-switch-label {
            margin-right: 10px;
            font-size: 0.9em;
            font-weight: bold;
            color: #555; /* Default (light mode) text */
        }
        .theme-switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }
        .theme-switch input { opacity: 0; width: 0; height: 0; }
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }
        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        input:checked + .slider {
            background-color: #00BFFF; /* Cyan untuk dark mode */
        }
        input:checked + .slider:before {
            transform: translateX(26px);
        }

        /* --- BARU: CSS UNTUK DARK MODE --- */
        body.dark-mode {
            background-color: #0a0a0a;
            color: #f0f0f0;
        }
        .dark-mode .theme-switch-label {
            color: #f0f0f0; /* Teks label jadi putih */
        }
        .dark-mode h1.main-title {
            color: #00BFFF;
            text-shadow: 0 0 10px #00BFFF, 0 0 20px #00BFFF, 0 0 5px #fff;
        }
        .dark-mode table {
            background-color: rgba(10, 20, 40, 0.85);
            border: 1px solid rgba(0, 191, 255, 0.3);
            box-shadow: 0 0 20px rgba(0, 191, 255, 0.2);
        }
        .dark-mode th {
            background-color: rgba(0, 191, 255, 0.1);
            color: #00BFFF;
            border-bottom: 1px solid rgba(0, 191, 255, 0.2);
        }
        .dark-mode td {
            border-bottom: 1px solid rgba(0, 191, 255, 0.2);
        }
        .dark-mode tr:hover {
            background-color: rgba(0, 191, 255, 0.05);
        }
        .dark-mode a {
            border-color: #00BFFF;
            color: #00BFFF;
            text-shadow: 0 0 5px rgba(0,191,255,0.5);
        }
        .dark-mode a:hover {
            background-color: #00BFFF;
            color: #0a0a0a;
            box-shadow: 0 0 15px #00BFFF;
        }
        .dark-mode ::-webkit-scrollbar-track {
            background: rgba(10, 20, 40, 0.5);
        }
        .dark-mode ::-webkit-scrollbar-thumb {
            background: #00BFFF;
        }
        .dark-mode ::-webkit-scrollbar-thumb:hover {
            background: #008fcc;
        }

    </style>
</head>
<body>

    <div id="map"></div>
    
    <div class="content-overlay">
        
        <div class="theme-switch-wrapper">
            <span class="theme-switch-label">Mode Gelap</span>
            <label class="theme-switch" for="theme-toggle">
                <input type="checkbox" id="theme-toggle" />
                <span class="slider round"></span>
            </label>
        </div>
        
        <h1 class="main-title">Data Spasial Kecamatan</h1>

        <?php
        //koneksi ke database
        $servername="localhost";
        $username="root";
        $password="";
        $dbname="latihan8";
        
        //membuat koneksi
        $conn=new mysqli($servername,$username,$password,$dbname);
        
        //cek koneksi
        if ($conn->connect_error){
            die("koneksi gagal" . $conn->connect_error);
        }
        $sql="SELECT*FROM data_kecamatan";
        $result = $conn->query($sql);

        // Link 'Input' kini ada di dalam overlay
        echo "<a href='input/index.html'>Input Data Baru</a>";
            //output data of each row
        if ($result->num_rows > 0) {
            $locations = [];
            echo "<table>
            <tr>
                <th>ID</th>
                <th>Nama Kecamatan</th>
                <th>Longitude</th>
                <th>Latitude</th>
                <th>Luas (km²)</th>
                <th>Jumlah Penduduk</th>
            </tr>";

            // Menampilkan tiap baris data
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row["id"] . "</td>
                        <td>" . $row["kecamatan"] . "</td>
                        <td>" . $row["longitude"] . "</td>
                        <td>" . $row["latitude"] . "</td>
                        <td>" . $row["luas"] . "</td>
                        <td>" . $row["jumlah_penduduk"] . "</td>
                    </tr>";
                if (isset($row['latitude']) && isset($row['longitude'])) {
                    $locations[] = [
                        'lat' => $row['latitude'],
                        'lon' => $row['longitude'],
                        'kecamatan' => $row['kecamatan']
                    ];
                }
            }

            echo "</table>";
        } else {
            echo "<p>Tidak ada data di database.</p>"; 
            $locations = []; 
        }
        
        //tutup koneksi
        $conn->close();
        ?>
        
    </div> <script>
        // --- BARU: LOGIKA MODE SWITCH ---

        // 1. Definisikan layer peta
        var lightLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19
        });
        
        var darkLayer = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
            subdomains: 'abcd',
            maxZoom: 20
        });

        // 2. Dapatkan elemen penting
        const themeToggle = document.getElementById('theme-toggle');
        const body = document.body;
        const themeLabel = document.querySelector('.theme-switch-label');

        // 3. Inisialisasi peta (tanpa layer awal)
        var map = L.map('map').setView([-7.7956, 110.3695], 10);

        // 4. Cek tema yang tersimpan di localStorage
        const savedTheme = localStorage.getItem('theme');

        if (savedTheme === 'dark') {
            body.classList.add('dark-mode');
            themeToggle.checked = true;
            darkLayer.addTo(map);
            themeLabel.textContent = "Mode Gelap";
        } else {
            // Default ke mode terang
            body.classList.remove('dark-mode');
            themeToggle.checked = false;
            lightLayer.addTo(map);
            themeLabel.textContent = "Mode Terang";
        }

        // 5. Tambahkan event listener ke switch
        themeToggle.addEventListener('change', function() {
            if (this.checked) {
                // Ganti ke Mode Gelap
                body.classList.add('dark-mode');
                map.removeLayer(lightLayer);
                map.addLayer(darkLayer);
                localStorage.setItem('theme', 'dark');
                themeLabel.textContent = "Mode Gelap";
            } else {
                // Ganti ke Mode Terang
                body.classList.remove('dark-mode');
                map.removeLayer(darkLayer);
                map.addLayer(lightLayer);
                localStorage.setItem('theme', 'light');
                themeLabel.textContent = "Mode Terang";
            }
        });

        // --- Akhir Logika Mode Switch ---


        // --- Logika Marker Peta (tidak berubah) ---
        var locations = <?php echo json_encode($locations); ?>;

        locations.forEach(function(location) {
            if (location.lat && location.lon) {
                L.marker([location.lat, location.lon]).addTo(map)
                    .bindPopup(location.kecamatan);
            }
        });
    </script>
</body>
</html>