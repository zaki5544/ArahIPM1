<?php

session_start();

if (!isset($_SESSION['ssLogin'])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once "../config.php";

$id = $_GET['nba'];
$foto = $_GET['foto'];

mysqli_query($koneksi, "DELETE FROM tbl_anggota WHERE nba = '$id'");
if ($foto != 'default.jpg') {
    unlink('../asset/image/' . $foto);
}

echo "<script>
        alert('DATA anggota berhasil dihapus..');
        document.location.href='anggota.php';
    </script>";
return;

?>