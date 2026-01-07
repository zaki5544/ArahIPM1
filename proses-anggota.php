<?php
session_start();

if (!isset($_SESSION["ssLogin"])) {
    header("location: ../auth/login.php");
    exit();
}

// Pastikan menggunakan require_once
require_once "../config.php";

if (isset($_POST['simpan'])) {
    $nba = $_POST['nba'];
    $nama = htmlspecialchars($_POST['nama']);
    $kelas = $_POST["kelas"];
    $bidang = $_POST["bidang"];
    $angkatan = htmlspecialchars($_POST['angkatan']);
    $foto = htmlspecialchars($_FILES['image']['name']);

    if ($foto != null) {
        $url = "add-anggota.php";
        $foto = uploadimg($url);
    } else {
        $foto = 'default.jpg';
    }

    mysqli_query($koneksi, "INSERT INTO tbl_anggota VALUES('$nba','$nama','$angkatan','$kelas','$bidang','$foto')");

    echo "<script>
                alert('Data siswa berhasil disimpan');
                document.location.href = 'add-anggota.php';
        </script>";
        return;
}   else if (isset($_POST['update'])) {
    $nba    = $_POST['nba'];
    $nama   = htmlspecialchars($_POST['nama']);
    $kelas  = $_POST['kelas'];
    $bidang = $_POST['bidang'];
    $angkatan= htmlspecialchars($_POST['angkatan']);
    $foto   = htmlspecialchars($_POST['fotoLama']);

    if ($_FILES['image']['error'] === 4) {
        $fotoAnggota = $foto;
    } else {
        $url = "anggota.php";
        $fotoAnggota = uploadimg($url);
        if ($foto != 'default.jpg') {
            @unlink('../asset/image/' . $foto);
        }
    }

    mysqli_query($koneksi, "UPDATE tbl_anggota SET
                            nama = '$nama',
                            kelas = '$kelas',
                            bidang = '$bidang',
                            angkatan = '$angkatan',
                            foto = '$fotoAnggota'
                            WHERE NBA = '$nba'
                            ");
    echo "<script>
            alert('Data anggota berhasil di update');
            document.location.href='anggota.php';
        </script>";
    return;
}
?>