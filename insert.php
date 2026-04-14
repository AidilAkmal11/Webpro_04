<?php
// Konfigurasi database
$host = "localhost";
$username = "root";
$password = "";
$database = "db_mahasiswa";
$port = 3307;

// Membuat koneksi
$conn = new mysqli($host, $username, $password, $database, $port);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
} else {

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nim = $_POST["nim"];
        $nama = $_POST["nama"];
        $jurusan = $_POST["jurusan"];

        // Query untuk memasukkan data
        $sql = "INSERT INTO Data_Mahasiswa (NIM, Nama, Jurusan) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $nim, $nama, $jurusan);

        if ($stmt->execute()) {
            header("Location: form.php");
            exit();
        } else {
            echo "<p>Error: " . $stmt->error . "</p>";
        }

        $stmt->close();
    }
}

$conn->close();
?>