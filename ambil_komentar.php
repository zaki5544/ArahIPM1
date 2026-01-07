<?php
$koneksi = new mysqli("localhost", "root", "", "db_organisasi");

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$sql = "SELECT * FROM komentar ORDER BY tanggal DESC";
$result = $koneksi->query($sql);

$komentar = [];
while ($row = $result->fetch_assoc()) {
    $komentar[] = $row;
}

echo json_encode($komentar);

$koneksi->close();
?>
