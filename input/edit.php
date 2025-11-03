<?php
// --- KONEKSI DATABASE ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "latihan8";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    // Jika koneksi gagal, tampilkan pesan error sederhana di halaman.
    // Ini lebih baik daripada die() yang menghentikan seluruh skrip.
    $errorMessage = "Koneksi Gagal: " . $conn->connect_error;
}

$kecamatan = $longitude = $latitude = $luas = $jumlah_penduduk = $errorMessage = $successMessage = '';
$id = 0;

// --- LOGIKA PENANGANAN FORM ---

// 1. Penanganan Permintaan POST (Update Data)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $kecamatan = $_POST['kecamatan'];
    $longitude = $_POST['longitude'];
    $latitude = $_POST['latitude'];
    $luas = $_POST['luas'];
    $jumlah_penduduk = $_POST['jumlah_penduduk'];

    if ($id > 0 && !$conn->connect_error) {
        $stmt = $conn->prepare("UPDATE data_kecamatan SET kecamatan=?, longitude=?, latitude=?, luas=?, jumlah_penduduk=? WHERE id=?");
        $stmt->bind_param("sdddii", $kecamatan, $longitude, $latitude, $luas, $jumlah_penduduk, $id);
        
        if ($stmt->execute()) {
            $successMessage = "Data berhasil diperbarui!";
        } else {
            $errorMessage = "Error saat memperbarui data: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $errorMessage = "ID tidak valid atau koneksi database gagal.";
    }
}
// 2. Penanganan Permintaan GET (Ambil Data untuk Form)
elseif (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($id > 0 && !$conn->connect_error) {
        $stmt = $conn->prepare("SELECT * FROM data_kecamatan WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $kecamatan = $row['kecamatan'];
            $longitude = $row['longitude'];
            $latitude = $row['latitude'];
            $luas = $row['luas'];
            $jumlah_penduduk = $row['jumlah_penduduk'];
        } else {
            $errorMessage = "Data tidak ditemukan.";
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Kecamatan</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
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

        /* --- Kontainer Form & Pesan --- */
        .form-container {
            width: 90%;
            max-width: 450px;
            padding: 2em;
            background-color: #ffffff;
            border: 1px solid #ddd;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border-radius: 10px;
        }
        
        h2 {
            text-align: center;
            margin-bottom: 1em;
            margin-top: 0;
            color: #333;
            font-weight: 500;
        }

        .message { text-align: center; padding: 1em; margin-bottom: 1em; border-radius: 8px; font-weight: 500; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        /* --- Elemen Form --- */
        label { display: block; margin-bottom: 0.5em; font-weight: 500; color: #444; }
        input[type="text"] { width: 100%; padding: 0.8em; margin-bottom: 1.2em; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; background-color: #fff; color: #333; transition: all 0.3s; }
        input[type="text"]:focus { border-color: #007BFF; box-shadow: 0 0 5px rgba(0,123,255,0.2); outline: none; }

        /* --- Tombol --- */
        input[type="submit"], .back-button {
            width: 100%;
            display: inline-block; 
            padding: 12px 25px;
            border: 2px solid #007BFF;
            border-radius: 8px;
            transition: all 0.3s ease; 
            font-weight: 500;
            text-transform: uppercase; 
            letter-spacing: 0.5px;
            cursor: pointer;
            font-size: 1em;
            box-sizing: border-box;
            text-align: center;
            margin-top: 10px;
        }
        input[type="submit"] { background-color: #007BFF; color: #ffffff; }
        input[type="submit"]:hover { background-color: #0056b3; border-color: #0056b3; }
        
        .back-button { background-color: transparent; color: #007BFF; text-decoration: none; }
        .back-button:hover { background-color: #f0f0f0; color: #0056b3; }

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

        /* Dark Mode Styles */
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
        .dark-mode #map { border-bottom-color: #333; }
        .dark-mode .form-container { background-color: #2a2a2a; border-color: #333; }
        .dark-mode h2, .dark-mode label { color: #f0f0f0; }
        .dark-mode .message.success { background-color: #1a3e29; color: #a7e0b4; border-color: #275c3a; }
        .dark-mode .message.error { background-color: #4d181f; color: #f8a0a8; border-color: #8b2c3b; }
        .dark-mode input[type="text"] { background-color: #333; border-color: #555; color: #f0f0f0; }
        .dark-mode input[type="text"]:focus { border-color: #007BFF; box-shadow: 0 0 8px rgba(0,123,255,0.5); }
        .dark-mode input[type="submit"] { background-color: #007BFF; border-color: #007BFF; color: #fff; }
        .dark-mode input[type="submit"]:hover { background-color: #009cff; border-color: #009cff; }
        .dark-mode .back-button { color: #009cff; border-color: #009cff; }
        .dark-mode .back-button:hover { background-color: rgba(0, 156, 255, 0.1); }
        .dark-mode .theme-switch-label { color: #f0f0f0; text-shadow: none; }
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
        <div class="form-container">
            <h2>Edit Data Kecamatan</h2>

            <?php if (!empty($errorMessage)): ?>
                <div class="message error"><?php echo $errorMessage; ?></div>
                <a href="../index.php" class="back-button">Kembali</a>
            <?php endif; ?>

            <?php if (!empty($successMessage)): ?>
                <div class="message success"><?php echo $successMessage; ?></div>
                <a href="../index.php" class="back-button">Kembali ke Halaman Utama</a>
            <?php elseif (empty($errorMessage)): ?>
                <form action="edit.php" method="post">
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                    
                    <label for="kec">Kecamatan:</label>
                    <input type="text" id="kec" name="kecamatan" value="<?php echo htmlspecialchars($kecamatan); ?>" required>
                    
                    <label for="long">Longitude:</label>
                    <input type="text" id="long" name="longitude" value="<?php echo htmlspecialchars($longitude); ?>" required>
                    
                    <label for="lat">Latitude:</label>
                    <input type="text" id="lat" name="latitude" value="<?php echo htmlspecialchars($latitude); ?>" required>
                    
                    <label for="luas">Luas (km²):</label>
                    <input type="text" id="luas" name="luas" value="<?php echo htmlspecialchars($luas); ?>" required>
                    
                    <label for="jml_ppdk">Jumlah Penduduk:</label>
                    <input type="text" id="jml_ppdk" name="jumlah_penduduk" value="<?php echo htmlspecialchars($jumlah_penduduk); ?>" required>
                    
                    <input type="submit" value="Update Data">
                    <a href="../index.php" class="back-button">Batal</a>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <script>
        var map = L.map('map').setView([-7.7956, 110.3695], 10);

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

        const savedTheme = localStorage.getItem('theme');

        if (savedTheme === 'dark') {
            body.classList.add('dark-mode');
            themeToggle.checked = true;
            darkLayer.addTo(map);
            if (themeLabel) themeLabel.textContent = "Mode Gelap";
        } else {
            body.classList.remove('dark-mode');
            themeToggle.checked = false;
            lightLayer.addTo(map);
            if (themeLabel) themeLabel.textContent = "Mode Terang";
        }

        themeToggle.addEventListener('change', function() {
            if (this.checked) {
                body.classList.add('dark-mode');
                map.removeLayer(lightLayer);
                map.addLayer(darkLayer);
                localStorage.setItem('theme', 'dark');
                if (themeLabel) themeLabel.textContent = "Mode Gelap";
            } else {
                body.classList.remove('dark-mode');
                map.removeLayer(darkLayer);
                map.addLayer(lightLayer);
                localStorage.setItem('theme', 'light');
                if (themeLabel) themeLabel.textContent = "Mode Terang";
            }
        });

        let marker;
        const latInput = document.getElementById('lat');
        const lonInput = document.getElementById('long');

        function updateMarker() {
            const lat = parseFloat(latInput.value);
            const lon = parseFloat(lonInput.value);
            if (!isNaN(lat) && !isNaN(lon)) {
                if (marker) {
                    marker.setLatLng([lat, lon]);
                } else {
                    marker = L.marker([lat, lon]).addTo(map);
                }
                map.setView([lat, lon], 13);
            }
        }

        // Panggil sekali di awal untuk menempatkan marker jika ada data
        updateMarker();

        latInput.addEventListener('input', updateMarker);
        lonInput.addEventListener('input', updateMarker);
    </script>
</body>
</html>
