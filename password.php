<?php

session_start();

if (!isset($_SESSION['ssLogin'])) {
    header("location:../auth.login.php");
    exit;
}

require_once "../config.php";

$title = "Ganti Password - PR IPM SMAMSATU";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

if (isset($_GET['msg'])) {
    $msg = $_GET['msg'];
} else {
    $msg = '';
}


$alert = "";
if ($msg == 'updated') {
    $alert = '<div class="alert alert-success alert-dismissible" style="display: none;" id="updated" role="alert">
    <i class="fa-solid fa-circle-check"></i> Ganti password berhasil..
 </div>';
}
if ($msg == 'err1') {
    $alert = '<div class="alert alert-danger alert-dismissible" style="display: none;" id="err1" role="alert">
    <i class="fa-solid fa-x"></i> Ganti password gagal.. konfrimasi password tidak sama..
 </div>';
}
if ($msg == 'err2') {
    $alert = '<div class="alert alert-danger alert-dismissible" style="display: none;" id="err2" role="alert">
    <i class="fa-solid fa-x"></i> Ganti password gagal.. Password lama tidak cocok..
 </div>';
}

?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Password</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item active">Ganti Password</li>
            </ol>
            <form action="proses-password.php" method="POST">
                <?php 
                    if ($msg !== '') {
                        echo $alert;
                    }
                ?>
                <div class="card mb-4">
                    <div class="card-header">
                        <span class="h5 my-2"><i class="fa-regular fa-pen-to-square"></i> Ganti Password</span>
                        <button type="submit" name="simpan" class="btn btn-primary float-end"><i
                                class="fa-regular fa-floppy-disk"></i> Simpan</button>
                        <button type="reset" name="reset" class="btn btn-danger float-end me-2"><i
                                class="fa-solid fa-x"></i> Reset</button>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 row">
                            <div class="col-7">
                                <label for="curPass" class="form-label">Password Lama</label>
                                <input type="password" class="form-control" id="curPass" name="curPass"
                                    placeholder="Masukkan password anda saat ini" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <div class="col-7">
                                <label for="newPass" class="form-label">Password Baru</label>
                                <input type="password" class="form-control" id="newPass" name="newPass" minlength="6"
                                    maxlength="50" placeholder="Masukkan password baru anda" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <div class="col-7">
                                <label for="confPass" class="form-label">Konfirmasi Password</label>
                                <input type="password" class="form-control" id="confPass" name="confPass"
                                    placeholder="Konfirmasi password baru anda">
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
                $('#err2').fadeIn('slow');
            }, 300)
            setTimeout(function () {
                $('#err2').fadeOut('slow');
            }, 3000)

            setTimeout(function () {
                $('#err1').fadeIn('slow');
            }, 300)
            setTimeout(function () {
                $('#err1').fadeOut('slow');
            }, 3000)

            setTimeout(function () {
                $('#updated').fadeIn('slow');
            }, 300)
            setTimeout(function () {
                $('#updated').fadeOut('slow');
            }, 3000)
        })

    </script>

    <?php

    require_once "../template/footer.php";

    ?>