<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "db_mahasiswa";
$port = 3307;

// Koneksi ke database
$conn = new mysqli($host, $username, $password, $database, $port);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Cek request POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];

    // Query delete
    $sql = "DELETE FROM Data_Mahasiswa WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: index.php"); // redirect ke halaman utama
        exit();
    } else {
        echo "Gagal menghapus data: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>