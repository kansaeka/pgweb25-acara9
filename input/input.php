<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Input Data</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <style>
        /* --- Pengaturan Dasar & Font --- */
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol";
            background-color: #f4f4f4; 
            color: #333; 
            transition: background-color 0.3s, color 0.3s;
        }

        /* --- Layout Baru: Peta di Atas --- */
        #map {
            width: 100%;
            height: 40vh;
            border-bottom: 1px solid #ddd;
        }

        .main-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 30px 20px;
            box-sizing: border-box;
        }

        /* --- Status Box --- */
        .status-box {
            width: 90%;
            max-width: 600px;
            padding: 2em;
            text-align: center;
            background-color: #ffffff;
            border: 1px solid #ddd;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border-radius: 10px;
        }

        .message {
            margin-bottom: 1.5em;
            font-size: 1.4em;
            font-weight: 500;
        }
        .success { color: #28a745; }
        .error { color: #dc3545; }

        .message::before {
            font-weight: 600;
            margin-right: 0.5em;
        }
        .success::before { content: '✔'; }
        .error::before { content: '✖'; }

        /* --- Tombol --- */
        a.back-button {
            display: inline-block; 
            padding: 12px 25px;
            background-color: #007BFF;
            border: 2px solid #007BFF;
            color: #ffffff;
            text-decoration: none; 
            border-radius: 8px;
            transition: all 0.3s ease; 
            font-weight: 500;
            text-transform: uppercase; 
            letter-spacing: 0.5px;
        }
        a.back-button:hover {
            background-color: #0056b3; 
            border-color: #0056b3;
        }

        /* --- Mode Switch --- */
        .theme-switch-wrapper { position: fixed; top: 15px; right: 20px; z-index: 10; display: flex; align-items: center; }
        .theme-switch-label { margin-right: 10px; font-size: 0.9em; font-weight: 500; color: #555; }
        .theme-switch { position: relative; display: inline-block; width: 50px; height: 28px; }
        .theme-switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 28px; }
        .slider:before { position: absolute; content: ""; height: 20px; width: 20px; left: 4px; bottom: 4px; background-color: white; transition: .4s; border-radius: 50%; }
        input:checked + .slider { background-color: #007BFF; }
        input:checked + .slider:before { transform: translateX(22px); }

        /* --- Dark Mode --- */
        body.dark-mode { background-color: #181818; color: #f0f0f0; }
        .dark-mode .theme-switch-label { color: #f0f0f0; }
        .dark-mode #map { border-bottom-color: #333; }
        .dark-mode .status-box { background-color: #2a2a2a; border-color: #333; }
        .dark-mode .success { color: #48ff7b; }
        .dark-mode .error { color: #ff556e; }
        .dark-mode a.back-button { background-color: #007BFF; border-color: #007BFF; color: #fff; }
        .dark-mode a.back-button:hover { background-color: #009cff; border-color: #009cff; }
    </style>
</head>
<body>
    
    <div class="theme-switch-wrapper">
        <span class="theme-switch-label">Mode Gelap</span>
        <label class="theme-switch" for="theme-toggle">
            <input type="checkbox" id="theme-toggle" />
            <span class="slider round"></span>
        </label>
    </div>

    <div id="map"></div>
    
    <div class="main-content">

        <div class="status-box">
            <?php
            $kecamatan = $_POST['kecamatan'];
            $longitude = $_POST['longitude'];
            $latitude = $_POST['latitude'];
            $luas = $_POST['luas'];
            $jumlah_penduduk = $_POST['jumlah_penduduk'];

            // Sesuaikan dengan setting MySQL
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "latihan8";

            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                // Jangan gunakan die() agar halaman tetap render
                echo "<div class='message error'>Koneksi Gagal: " . $conn->connect_error . "</div>";
            } else {
                // Gunakan prepared statements untuk keamanan
                $stmt = $conn->prepare("INSERT INTO data_kecamatan (kecamatan, longitude, latitude, luas, jumlah_penduduk) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sdddi", $kecamatan, $longitude, $latitude, $luas, $jumlah_penduduk);

                if ($stmt->execute()) {
                    echo "<div class='message success'>Data berhasil ditambahkan!</div>";
                } else {
                    echo "<div class='message error'>Error: " . $stmt->error . "</div>";
                }

                $stmt->close();
                $conn->close();
            }
            ?>
            
            <a href="../index.php" class="back-button">Kembali ke Halaman Utama</a>
        </div>
    </div>

    <script>
        // --- LOGIKA MODE SWITCH ---
        var lightLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19
        });
        
        var darkLayer = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
            subdomains: 'abcd',
            maxZoom: 20
        });

        const themeToggle = document.getElementById('theme-toggle');
        const body = document.body;
        const themeLabel = document.querySelector('.theme-switch-label');

        var map = L.map('map', { zoomControl: false }).setView([-7.7956, 110.3695], 10); // zoomControl: false agar tidak mengganggu

        const savedTheme = localStorage.getItem('theme');

        if (savedTheme === 'dark') {
            body.classList.add('dark-mode');
            themeToggle.checked = true;
            darkLayer.addTo(map);
            themeLabel.textContent = "Mode Gelap";
        } else {
            body.classList.remove('dark-mode');
            themeToggle.checked = false;
            lightLayer.addTo(map);
            themeLabel.textContent = "Mode Terang";
        }

        themeToggle.addEventListener('change', function() {
            if (this.checked) {
                body.classList.add('dark-mode');
                map.removeLayer(lightLayer);
                map.addLayer(darkLayer);
                localStorage.setItem('theme', 'dark');
                themeLabel.textContent = "Mode Gelap";
            } else {
                body.classList.remove('dark-mode');
                map.removeLayer(darkLayer);
                map.addLayer(lightLayer);
                localStorage.setItem('theme', 'light');
                themeLabel.textContent = "Mode Terang";
            }
        });
    </script>
</body>
</html>