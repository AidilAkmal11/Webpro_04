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

// Query ambil data
$sql = "SELECT * FROM Data_Mahasiswa";
$result = $conn->query($sql);

// Tampilkan data ke tabel
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['Id']}</td>";
        echo "<td>{$row['NIM']}</td>";
        echo "<td>{$row['Nama']}</td>";
        echo "<td>{$row['Jurusan']}</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4'>Tidak ada data</td></tr>";
}

$conn->close();
?>