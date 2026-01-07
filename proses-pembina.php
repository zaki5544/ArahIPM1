<?php

session_start();

if (!isset($_SESSION['ssLogin'])) {
    header("location:../auth/login.php");
    exit();
}

require_once "../config.php";

if (isset($_POST['simpan'])) {
    $nbm = htmlspecialchars($_POST['nbm']);
    $nama = htmlspecialchars($_POST['nama']);
    $nohp = htmlspecialchars($_POST['nohp']);
    $pendidikan = $_POST['pendidikan'];
    $alamat = htmlspecialchars($_POST['alamat']);
    $foto = htmlspecialchars($_FILES['image']['name']);

    $cekNbm = mysqli_query($koneksi, "SELECT nbm FROM tbl_pembina WHERE nbm = '$nbm'");
    if (mysqli_num_rows($cekNbm) > 0) {
        header('location:add-pembina.php?msg=cancel');
        return;
    }

    if ($foto != null) {
        $url = "add-pembina.php";
        $foto = uploadimg($url);
    } else {
        $foto = 'default.jpg';
    }

    mysqli_query($koneksi, "INSERT INTO tbl_pembina VALUES (null,'$nbm','$nama','$alamat','$nohp','$pendidikan','$foto')");

    header("location:add-pembina.php?msg=added");
    return;
}



if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nbm = htmlspecialchars($_POST['nbm']);
    $nama = htmlspecialchars($_POST['nama']);
    $nohp = htmlspecialchars($_POST['nohp']);
    $pendidikan = $_POST['pendidikan'];
    $alamat = htmlspecialchars($_POST['alamat']);
    $foto = htmlspecialchars($_POST['fotoLama']);

    $sqlPembina = mysqli_query($koneksi, "SELECT * FROM tbl_pembina WHERE id = $id");
    $data = mysqli_fetch_array($sqlPembina);
    $curNBM = $data['nbm'];

    $newNBM = mysqli_query($koneksi, "SELECT nbm FROM tbl_pembina WHERE nbm = '$nbm'");
    
    if ($nbm !== $curNBM) {
        if (mysqli_num_rows($newNBM) > 0) {
            header("location:pembina.php?msg=cancel");
            return;
        }
    }

    if ($_FILES['image']['error'] === 4) {
        $fotoPembina = $foto;
    } else {
        $url = "pembina.php";
        $fotoPembina = uploadimg($url);
        if ($foto !== 'default.jpg') {
            @unlink('../asset/image/' . $foto);
        }
    }

    mysqli_query($koneksi, "UPDATE tbl_pembina SET
                            nbm = '$nbm',
                            nama = '$nama',
                            nohp = '$nohp',
                            pendidikan = '$pendidikan',
                            alamat = '$alamat',
                            foto = '$fotoPembina'
                            WHERE id = $id
                            ");

    header("location:pembina.php?msg=updated");
    return;
}



?>