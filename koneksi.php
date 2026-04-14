<?php
// Konfigurasi koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_mahasiswa";
$port = 3307;

// Membuat koneksi
$conn = new mysqli($host, $user, $pass, $db, $port);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
} else {

    // Data yang akan dimasukkan
    $nim = "12345678";
    $nama = "Budi Santoso";
    $jurusan = "Teknik Informatika";

    // Query untuk memasukkan data
    $sql = "INSERT INTO Data_Mahasiswa (NIM, Nama, Jurusan) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nim, $nama, $jurusan);

    if ($stmt->execute()) {
        echo "Data berhasil ditambahkan";
    } else {
        echo $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>