<?php

session_start();

if (!isset($_SESSION['ssLogin'])) {
    header("Location:../auth/login.php");
    exit();
}

require_once "../config.php";
$title = "TAMBAH PEMBINA - PRIPMSMAMSATU";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

if (isset($_GET['msg'])) {
    $msg = $_GET['msg'];
} else {
    $msg = "";
}

$alert = '';
if ($msg == 'cancel') {
    $alert = '<div class="alert alert-danger alert-dismissible" style="display: none;" id="cancel" role="alert">
    <i class="fa-solid fa-triangle-exclamation"></i> Tambah Pembina/kabid gagal, NBM sudah ada ..
 </div>';
}
if ($msg == 'notimage') {
    $alert = '<div class="alert alert-danger alert-dismissible" style="display: none;" id="notimage" role="alert">
    <i class="fa-solid fa-xmark"></i> Tambah Pembina/kabid gagal, file yang anda upload bukan gambar ..
 </div>';
}
if ($msg == 'oversize') {
    $alert = '<div class="alert alert-danger alert-dismissible" style="display: none;" id="oversize" role="alert">
    <i class="fa-solid fa-xmark-large"></i> Tambah Pembina/kabid gagal, maximal ukuran gambar 1 MB ..
 </div>';
}
if ($msg == 'added') {
    $alert = '<div class="alert alert-success alert-dismissible" style="display: none;" id="added" role="alert">
    <i class="fa-solid fa-circle-check"></i> Tambah Pembina/Kabid berhasil ..
 </div>';
}


?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Tambah PJ</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="pembina.php">Penanggung jawab</a></li>
                <li class="breadcrumb-item active">Tambah PJ</li>
            </ol>
            <form action="proses-pembina.php" method="POST" enctype="multipart/form-data">
                <?php if ($msg != '') {
                    echo $alert;
                } ?>
                <div class="card mb-4">
                    <div class="card-header">
                        <span class="h5 my-2"><i class="fa-solid fa-person-circle-plus"></i> Tambah PJ</span>
                        <button type="submit" name="simpan" class="btn btn-primary float-end"><i
                                class="fa-regular fa-floppy-disk"></i> Simpan</button>
                        <button type="reset" name="reset" class="btn btn-danger float-end me-2"><i
                                class="fa-solid fa-xmark"></i> Reset</button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-8">
                                <div class="mb-3 row">
                                    <label for="nbm" class="col-sm-2 col-form-label">NBM/NBA</label>
                                    <label for="nbm" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -40px;">
                                        <input type="text" name="nbm" pattern="[0-9]{6,}" title="minimal 6 angka"
                                            class="form-control ps-2 border-0 border-bottom" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="nama" class="col-sm-2 col-form-label">Nama</label>
                                    <label for="nama" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -40px;">
                                        <input type="text" name="nama" class="form-control ps-2 border-0 border-bottom"
                                            required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="nohp" class="col-sm-2 col-form-label">Nohp</label>
                                    <label for="nohp" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -40px;">
                                        <input type="text" name="nohp" pattern="[0-9]{8,}" title="minimal 8 angka"
                                            class="form-control ps-2 border-0 border-bottom" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="pendidikan" class="col-sm-2 col-form-label">Pendidikan</label>
                                    <label for="pendidikan" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -40px;">
                                        <select name="pendidikan" id="pendidikan"
                                            class="form-select border-0 border-bottom" required>
                                            <option value="" selected>--Pilih Pendidikan terakhir--</option>
                                            <option value="SMP">SMP</option>
                                            <option value="SMA">SMA</option>
                                            <option value="S1">S1</option>
                                            <option value="S2">S2</option>
                                            <option value="S3">S3</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="alamat" class="col-sm-2 col-form-label">Alamat</label>
                                    <label for="alamat" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -40px;">
                                        <textarea name="alamat" id="alamat" cols="6" rows="2"
                                            placeholder="Alamat lengkap" class="form-control" required></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4 text-center px-5">
                                <img src="../asset/image/default.jpg" class="mb-3" width="40%" alt="">
                                <input type="file" name="image" class="form-control form-control-sm">
                                <small class="text-dark">Pilih foto png,jpg,atau jpeg, max 1MB</small>
                                <div><small class="text-dark">width = height</small></div>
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