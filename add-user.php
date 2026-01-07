<?php

session_start();

if (!isset($_SESSION["ssLogin"])) {
    header("location:../auth/login.php");
    exit;
}

require_once "../config.php";

$title = "Tambah user - PR IPM SMAMSATU";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

if (isset($_GET['msg'])) {
    $msg = $_GET['msg'];
} else {
    $msg = '';
}

$alert = '';
if ($msg == 'cancel') {
    $alert = '<div class="alert alert-danger alert-dismissible" style="display: none;" id="cancel" role="alert">
    <i class="fa-solid fa-triangle-exclamation"></i> Tambah user gagal, username sudah ada..
 </div>';
}
if ($msg == 'notimage') {
   $alert = '<div class="alert alert-danger alert-dismissible" style="display: none;" id="notimage" role="alert">
    <i class="fa-solid fa-xmark-large"></i> Tambah user gagal, file yang anda upload bukan gambar boss..
 </div>';
}
if ($msg == 'oversize') {
    $alert = '<div class="alert alert-danger alert-dismissible" style="display: none;" id="oversize" role="alert">
    <i class="fa-solid fa-xmark-large"></i> Tambah user gagal, maximal ukuran gambar 1 MB..
 </div>';
}
if ($msg == 'added') {
    $alert = '<div class="alert alert-success alert-dismissible" style="display: none;" id="added" role="alert">
    <i class="fa-solid fa-circle-check"></i> Tambah User berhasil, segera ganti password anda !
 </div>';
}

?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Tambah user</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item active">Tambah user</li>
            </ol>
            <form action="proses-user.php" method="POST" enctype="multipart/form-data">
                <?php
                if ($msg !== '') {
                    echo $alert;
                }
                ?>
                <div class="card">
                    <div class="card-header">
                        <span class="h5 my-2"><i class="fa-regular fa-square-plus"></i> Tambah User</span>
                        <button type="submit" name="simpan" class="btn btn-primary float-end"><i
                                class="fa-solid fa-floppy-disk"></i> Simpan</button>
                        <button type="reset" name="reset" class="btn btn-danger float-end me-2"><i
                                class="fa-solid fa-xmark"></i> Reset</button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-8">
                                <div class="mb-3 row">
                                    <label for="username" class="col-sm-2 col-form-label">Username</label>
                                    <label for="" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -40px;">
                                        <input type="text" pattern="[A-Za-z0-9]{3,}"
                                            title="minimal 3 karakter dengan kombinasi huruf besar kecil dan angka"
                                            class="form-control border-0 border-bottom" id="username" name="username"
                                            maxlength="9" placeholder="Isi Username" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="username" class="col-sm-2 col-form-label">Nama</label>
                                    <label for="" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -40px;">
                                        <textarea name="nama" id="nama" cols="10" rows="1"
                                            class="form-control border-0 border-bottom" placeholder="Nama lengkap"
                                            required></textarea>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="username" class="col-sm-2 col-form-label">Jabatan</label>
                                    <label for="" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -40px;">
                                        <select name="jabatan" id="jabatan" class="form-select border-0 border-bottom"
                                            required>
                                            <option value="" selected>--Pilih Jabatan--</option>
                                            <option value="Pembina">Pembina</option>
                                            <option value="Ketua Umum">Ketua Umum</option>
                                            <option value="Sekretaris Umum">Sekretaris Umum</option>
                                            <option value="Bendahara Umum">Bendahara Umum</option>
                                            <option value="Ketua Bidang">Ketua Bidang</option>
                                            <option value="Anggota">Anggota</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="username" class="col-sm-2 col-form-label">Kelas</label>
                                    <label for="" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -40px;">
                                        <input type="text" pattern="[A-Za-z0-9]{6,}"
                                            title="minimal 6 karakter dengan kombinasi huruf besar kecil dan angka"
                                            class="form-control border-0 border-bottom" id="kelas" name="kelas"
                                            maxlength="7" placeholder="Isi dengan kelas saat ini" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4 text-center px-5">
                                <img src="../asset/image/default.jpg" alt="profil user" class="mb-3" width="40%">
                                <input type="file" name="image" class="form-control form-control-sm">
                                <small class="text-dark">Pilih foto PNG, JPG ATAU JPEG maximal 1 MB</small>
                                <div><small class="text-dark">Lebar = Tinggi</small></div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>



    <script>
        $(document).ready(function () {
            setTimeout(function () {
                $('#added').fadeIn('slow');
            }, 300)
            setTimeout(function () {
                $('#added').fadeOut('slow');
            }, 3000)

            setTimeout(function () {
                $('#oversize').fadeIn('slow');
            }, 300)
            setTimeout(function () {
                $('#oversize').fadeOut('slow');
            }, 3000)

            setTimeout(function () {
                $('#notimage').fadeIn('slow');
            }, 300)
            setTimeout(function () {
                $('#notimage').fadeOut('slow');
            }, 3000)

            setTimeout(function () {
                $('#cancel').fadeIn('slow');
            }, 300)
            setTimeout(function () {
                $('#cancel').fadeOut('slow');
            }, 3000)
        })

    </script>



    <?php

    require_once "../template/footer.php";

    ?>