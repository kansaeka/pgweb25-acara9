<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Database Kapanewon</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <style>
        /* --- Pengaturan Dasar & Font --- */
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol";
            color: #333; 
            transition: background-color 0.3s, color 0.3s;
            background: #87CEEB; /* Sky Blue */
            background: 
                linear-gradient(to bottom, rgba(255,255,255,0.8) 0%, rgba(255,255,255,0) 100%),
                radial-gradient(ellipse at top left, rgba(255,255,255,0.6) 0%, rgba(255,255,255,0) 50%),
                radial-gradient(ellipse at top right, rgba(255,255,255,0.7) 0%, rgba(255,255,255,0) 40%),
                radial-gradient(ellipse at bottom left, rgba(255,255,255,0.5) 0%, rgba(255,255,255,0) 60%),
                radial-gradient(ellipse at bottom right, rgba(255,255,255,0.6) 0%, rgba(255,255,255,0) 50%);
            background-attachment: fixed;
        }

        /* --- Layout Baru: Peta di Atas --- */
        #map {
            width: 100%;
            height: 45vh; /* Tinggi peta: 45% dari tinggi viewport */
        }

        .main-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 20px;
            box-sizing: border-box;
        }

        /* --- Judul Utama (Tema Asli) --- */
        h1.main-title {
            font-size: 2.8em;
            color: #007BFF; 
            text-shadow: 0 0 8px rgba(0,123,255,0.7), 0 0 3px #fff;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-top: 0;
            margin-bottom: 20px;
            font-weight: 600;
        }

        /* --- Tabel (Tema Asli) --- */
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

        /* --- Tombol/Link (Tema Asli) --- */
        a.button-main {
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
        a.button-main:hover {
            background-color: #007BFF;
            color: #ffffff;
            box-shadow: 0 0 15px #007BFF;
        }

        /* --- Link Aksi di dalam Tabel (Tema Asli) --- */
        td a {
            display: inline;
            padding: 2px 5px;
            margin: 0;
            background-color: transparent;
            border: none;
            color: #007BFF;
            text-decoration: underline;
            border-radius: 3px;
            font-weight: normal;
            text-transform: none;
            letter-spacing: 0;
            text-shadow: none;
        }
        td a:hover {
            background-color: #007BFF;
            color: #ffffff !important;
            text-decoration: none;
            box-shadow: none;
        }

        /* --- Scrollbar (Tema Asli) --- */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: rgba(0, 0, 0, 0.1); }
        ::-webkit-scrollbar-thumb { background: #007BFF; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #0056b3; }

        /* --- Custom Popup --- */
        .custom-popup .leaflet-popup-content-wrapper {
            background: rgba(255, 255, 255, 0.9);
            color: #333;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.2);
        }
        .custom-popup .leaflet-popup-tip-container {
            visibility: hidden;
        }
        .custom-popup .leaflet-popup-content {
            margin: 15px;
            font-size: 1.1em;
        }
        .custom-popup h3 {
            margin: 0 0 10px;
            color: #007BFF;
            font-size: 1.4em;
        }
        .custom-popup p {
            margin: 5px 0;
        }
        .dark-mode .custom-popup .leaflet-popup-content-wrapper {
            background: rgba(20, 30, 50, 0.9);
            color: #f0f0f0;
            border: 1px solid rgba(0, 191, 255, 0.5);
        }
        .dark-mode .custom-popup h3 {
            color: #00BFFF;
        }

        /* --- Mode Switch --- */
        .theme-switch-wrapper {
            position: fixed; /* Diubah ke fixed */
            top: 20px;
            right: 40px;
            z-index: 1000; /* Pastikan di atas segalanya */
            display: flex;
            align-items: center;
        }
        .theme-switch-label {
            margin-right: 10px;
            font-size: 0.9em;
            font-weight: bold;
            color: #555;
            text-shadow: 0 0 2px rgba(255,255,255,0.7);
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
            background-color: #00BFFF;
        }
        input:checked + .slider:before {
            transform: translateX(26px);
        }

        /* --- Dark Mode (Tema Asli) --- */
        body.dark-mode {
            color: #f0f0f0;
            background: #000;
            background-image: 
                radial-gradient(white, rgba(255,255,255,.2) 2px, transparent 40px),
                radial-gradient(white, rgba(255,255,255,.15) 1px, transparent 30px),
                radial-gradient(white, rgba(255,255,255,.1) 2px, transparent 40px),
                radial-gradient(rgba(255,255,255,.4), rgba(255,255,255,.1) 2px, transparent 30px);
            background-size: 550px 550px, 350px 350px, 250px 250px, 150px 150px; 
            background-position: 0 0, 40px 60px, 130px 270px, 70px 100px;
            background-attachment: fixed;
        }
        .dark-mode .theme-switch-label {
            color: #f0f0f0;
            text-shadow: none;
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
        .dark-mode a.button-main {
            border-color: #00BFFF;
            color: #00BFFF;
            text-shadow: 0 0 5px rgba(0,191,255,0.5);
        }
        .dark-mode a.button-main:hover {
            background-color: #00BFFF;
            color: #0a0a0a;
            box-shadow: 0 0 15px #00BFFF;
        }
        .dark-mode td a {
            color: #00BFFF;
        }
        .dark-mode td a:hover {
            background-color: #00BFFF;
            color: #0a0a0a !important;
        }
        .dark-mode ::-webkit-scrollbar-track { background: rgba(10, 20, 40, 0.5); }
        .dark-mode ::-webkit-scrollbar-thumb { background: #00BFFF; }
        .dark-mode ::-webkit-scrollbar-thumb:hover { background: #008fcc; }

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
        
        <h1 class="main-title">Database Kapanewon Kabupaten Sleman</h1>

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
        echo "<a href='input/index.html' class='button-main'>Input Data Baru</a>";
            //output data of each row
        if ($result->num_rows > 0) {
            $locations = [];
            echo "<table class='table table-striped table-bordered'>
            <tr class='text-center'>
                <th><i class='fas fa-id-card'></i> ID</th>
                <th><i class='fas fa-map-marker-alt'></i> Nama Kecamatan</th>
                <th><i class='fas fa-ruler-horizontal'></i> Longitude</th>
                <th><i class='fas fa-ruler-vertical'></i> Latitude</th>
                <th><i class='fas fa-chart-area'></i> Luas (km²)</th>
                <th><i class='fas fa-users'></i> Jumlah Penduduk</th>
                <th><i class='fas fa-cogs'></i> Aksi</th>
            </tr>";

            // Menampilkan tiap baris data
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row["id"] . "</td>
                        <td>" . $row["kecamatan"] . "</td>
                        <td>" . $row["longitude"] . "</td>
                        <td>" . $row["latitude"] . "</td>
                        <td>" . $row["luas"] . "</td>
                        <td>" . number_format($row["jumlah_penduduk"]) . "</td>
                        <td class='text-center'>
                            <a href='input/edit.php?id=" . $row["id"] . "' class='btn btn-primary btn-sm'>Edit</a>
                            <a href='delete.php?id=" . $row["id"] . "' class='btn btn-danger btn-sm'>Hapus</a>
                        </td>
                    </tr>";
                if (isset($row['latitude']) && isset($row['longitude'])) {
                    $locations[] = [
                        'lat' => $row['latitude'],
                        'lon' => $row['longitude'],
                        'kecamatan' => $row['kecamatan'],
                        'luas' => $row['luas'],
                        'jumlah_penduduk' => number_format($row['jumlah_penduduk'])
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
                const popupContent = `
                    <h3>${location.kecamatan}</h3>
                    <p><strong>Luas:</strong> ${location.luas} km²</p>
                    <p><strong>Jumlah Penduduk:</strong> ${location.jumlah_penduduk}</p>
                `;
                L.marker([location.lat, location.lon]).addTo(map)
                    .bindPopup(popupContent, { className: 'custom-popup' });
            }
        });
    </script>
</body>
</html>