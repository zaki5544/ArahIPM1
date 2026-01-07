<?php

session_start();

if (!isset($_SESSION["ssLogin"])) {
    header("location:../auth/login.php");
    exit;
}


require_once "../config.php";

// jika tombol simpan ditekan
if (isset($_POST['simpan'])) {
   // ambil value elemen yg diposting
   $username  = trim(htmlspecialchars($_POST['username'])); 
   $nama      = trim(htmlspecialchars($_POST['nama']));
   $jabatan   = $_POST['jabatan'];
   $kelas     = trim(htmlspecialchars($_POST['kelas']));
   $gambar    = trim(htmlspecialchars($_FILES['image']['name']));
   $password  = 240507;
   $pass      = password_hash($password, PASSWORD_DEFAULT);

   // cek username
   $cekUsername = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE username = '$username'");
    if (mysqli_num_rows($cekUsername) > 0) {
        header("location:add-user.php?msg=cancel");
        return;
    }

    // upload gambar
    if ($gambar != null) {
        $url = 'add-user.php';
        $gambar = uploadimg($url);
    } else {
        $gambar = 'default.jpg';
    }

    mysqli_query($koneksi, "INSERT INTO tbl_user VALUES(null, '$username','$pass','$nama','$kelas','$jabatan','$gambar')");

    header("location:add-user.php?msg=added");
    return;
}


?>