<?php
// Sesuaikan dengan setting MySQL
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "latihan8";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Koneksi Gagal: " . $conn->connect_error);
}

// Ambil ID dari URL dan pastikan itu integer
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Gunakan prepared statements untuk keamanan
    $stmt = $conn->prepare("DELETE FROM data_kecamatan WHERE id = ?");
    $stmt->bind_param("i", $id);

    if (!$stmt->execute()) {
        echo "Error saat menghapus data: " . $stmt->error;
    }
    
    $stmt->close();
}

$conn->close();

// Redirect kembali ke halaman utama setelah operasi selesai
header("Location: index.php");
exit();
?>
