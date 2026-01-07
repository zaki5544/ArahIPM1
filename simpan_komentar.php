<?php
$koneksi = new mysqli("localhost", "root", "", "db_organisasi");

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $komentar = $_POST["komentar"];
    $sql = "INSERT INTO komentar (komentar) VALUES ('$komentar')";
    if ($koneksi->query($sql) === TRUE) {
        echo "Berhasil";
    } else {
        echo "Error: " . $sql . "<br>" . $koneksi->error;
    }
}

$koneksi->close();
?>
