<?php

session_start();

if (!isset($_SESSION["ssLogin"])) {
    header("location:../auth/login.php");
    exit;
}


require_once "../config.php";

$title = "Profile organisasi - PR IPM SMAMSATU";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

if (isset($_GET['msg'])) {
    $msg = $_GET['msg'];
} else {
    $msg = '';
}

$alert = '';
if ($msg == 'notimage') {
    $alert = '<div class="alert alert-danger alert-dismissible" style="display: none;" id="notimage" role="alert">
    <i class="fa-regular fa-circle-xmark"></i> Update data organisasi gagal, file yang anda upload bukan gambar boss..
 </div>';
}
if ($msg == 'oversize') {
    $alert = '<div class="alert alert-danger alert-dismissible" style="display: none;" id="oversize" role="alert">
    <i class="fa-solid fa-triangle-exclamation"></i> update data organisasi gagal, maximal ukuran gambar 1 MB..
 </div>';
}
if ($msg == 'updated') {
    $alert = '<div class="alert alert-success alert-dismissible" style="display: none;" id="updated" role="alert">
    <i class="fa-solid fa-circle-check"></i> Data organisasi berhasil di perbaharui..
 </div>';
}


$organisasi = mysqli_query($koneksi,"SELECT * FROM tbl_organisasi WHERE id = 1");
$data = mysqli_fetch_array($organisasi);

?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Organisasi</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item active">Profile organisasi</li>
            </ol>

            <form action="proses-organisasi.php" method="POST" enctype="multipart/form-data">
                <?php
                if ($msg !== '') {
                    echo $alert;
                }
                ?>
            <div class="card">
                <div class="card-header">
                    <span class="h5"><i class="fa-solid fa-people-roof"></i> Data organisasi</span>
                    <button type="submit" name="simpan" class="btn btn-primary float-end"><i
                            class="fa-regular fa-floppy-disk"></i> Simpan</button>
                    <button type="reset" name="reset" class="btn btn-danger float-end me-1"><i
                            class="fa-solid fa-xmark"></i> Reset</button>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-4 text-center px-5">
                            <input type="hidden" name="gbrLama" value="<?= $data ['gambar'] ?>">
                            <img src="../asset/image/<?= $data ['gambar'] ?>" alt="gambar organisasi" class="mb-3" width="100%">
                            <input type="file" name="image" class="form-control form-control-sm">
                            <small class="text-secondary">Pilih gambar PNG, JPG atau JPEG dengan maximal 1 MB</small>
                        </div>
                        <div class="col-8">
                            <input type="hidden" name="id" value="<?= $data['id']?>">
                            <div class="mb-3 row">
                            <label for="nama" class="col-sm-2 col-form-label">Nama</label>
                            <label for="nama" class="col-sm-2 col-form-label">:</label>
                            <div class="col-sm-9" style="margin-left: -80px;">
                                <input type="text" class="form-control border-0 border-bottom" id="nama" name="nama"
                                    value="<?= $data ['nama'] ?>" placeholder="nama organisasi" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="email" class="col-sm-2 col-form-label">Email</label>
                            <label for="email" class="col-sm-2 col-form-label">:</label>
                            <div class="col-sm-9" style="margin-left: -80px;">
                                <input type="email" class="form-control border-0 border-bottom" id="email" name="email"
                                    value="<?= $data ['email'] ?>" placeholder="email organisasi" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="status" class="col-sm-2 col-form-label">Status</label>
                            <label for="status" class="col-sm-2 col-form-label">:</label>
                            <div class="col-sm-9" style="margin-left: -80px;">
                                <select name="status" id="status" class="form-select border-0 border-bottom" required>
                                   <!-- <option value="59">59</option>
                                    <option value="60">60</option> -->
                                    <?php
                                    $status = ['58', '59', '60'];
                                    foreach($status as $stt){
                                        if ($data['status'] == $stt) { ?>
                                            <option value="<?= $stt ?>" selected><?= $stt ?></option>
                                            <?php } else { ?>
                                            <option value="<?= $stt ?>"><?= $stt ?></option>
                                        <?php
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="alamat" class="col-sm-2 col-form-label">Alamat</label>
                            <label for="alamat" class="col-sm-2 col-form-label">:</label>
                            <div class="col-sm-9" style="margin-left: -80px;">
                                <textarea name="alamat" id="alamat" cols="10" rows="2" class="form-control" required><?= $data ['alamat'] ?></textarea>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="visimisi" class="col-sm-2 col-form-label">Visi dan Misi</label>
                            <label for="visimisi" class="col-sm-2 col-form-label">:</label>
                            <div class="col-sm-9" style="margin-left: -80px;">
                                <textarea name="visimisi" id="visimisi" cols="10" rows="2" class="form-control" required><?= $data ['visimisi'] ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </form>
        </div>
    </main>



    <script>
        $(document).ready(function () {
            $(document).on('click', "#btnHapus", function(){
                $('#mdlHapus').modal('show');
                let id = $(this).data('id');
                $('#btnMdlHapus').attr('href', "hapus-proker.php?id=" + id);
            })


            setTimeout(function () {
                $('#notimage').fadeIn('slow');
            }, 300)
            setTimeout(function () {
                $('#notimage').fadeOut('slow');
            }, 3000)

            setTimeout(function () {
                $('#oversize').fadeIn('slow');
            }, 300)
            setTimeout(function () {
                $('#oversize').fadeOut('slow');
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