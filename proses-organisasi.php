<?php

session_start();

if (!isset($_SESSION["ssLogin"])) {
    header("location:../auth/login.php");
    exit;
}

require_once "../config.php";

//jika tombol simpan ditekan
if (isset($_POST['simpan'])) {
    //ambil value yang di posting
    $id         = $_POST['id'];
    $nama       = trim(htmlspecialchars($_POST['nama']));
    $email      = trim(htmlspecialchars($_POST['email']));
    $status     = $_POST['status'];
    $alamat     = trim(htmlspecialchars($_POST['alamat']));
    $visimisi   = trim(htmlspecialchars($_POST['visimisi']));
    $gbr        = trim(htmlspecialchars($_POST['gbrLama']));


    //cek apakaah gambar user
    if ($_FILES['image']['error'] === 4) {
        $gbrOrganisasi = $gbr;
    } else {
        $url = 'profile-organisasi.php' ;
        $gbrOrganisasi = uploadimg($url);
        @unlink('../asset/image/' . $gbr);
    }

    // update data
    mysqli_query($koneksi, "UPDATE tbl_organisasi SET
                            nama = '$nama',
                            email = '$email',
                            status = '$status',
                            alamat = '$alamat',
                            visimisi = '$visimisi',
                            gambar = '$gbrOrganisasi'
                            WHERE id = $id
                            ");
    header("location:profile-organisasi.php?msg=updated");
    return;
}
?>