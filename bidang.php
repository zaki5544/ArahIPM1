<?php


session_start();

if (!isset($_SESSION["ssLogin"])) {
    header("location:../auth/login.php");
    exit();
}

require_once "../config.php";

$title = "BIDANG - PR IPM SMAMSATU";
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
    <i class="fa-solid fa-circle-exclamation"></i> Tambah proker gagal, proker sudah terdaftar ..
 </div>';
}
if ($msg == 'cancelupdate') {
    $alert = '<div class="alert alert-danger alert-dismissible" style="display: none;" id="cancelupdate" role="alert">
    <i class="fa-solid fa-circle-exclamation"></i> Update proker gagal, proker sudah terdaftar ..
 </div>';
}
if ($msg == 'added') {
    $alert = '<div class="alert alert-success alert-dismissible" style="display: none;" id="added" role="alert">
    <i class="fa-solid fa-circle-check"></i> Tambah proker berhasil ..
 </div>';
}
if ($msg == 'deleted') {
    $alert = '<div class="alert alert-success alert-dismissible" style="display: none;" id="deleted" role="alert">
    <i class="fa-solid fa-trash-can"></i> Proker berhasil dihapus ..
 </div>';
}
if ($msg == 'updated') {
    $alert = '<div class="alert alert-success alert-dismissible" style="display: none;" id="updated" role="alert">
    <i class="fa-solid fa-check"></i> Proker berhasil di perbaharui .. 
 </div>';
}

?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Bidang IPM</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item active">Bidang IPM</li>
            </ol>
            <?php
            if ($msg !== '') {
                echo $alert;
            }
            ?>
            <div class="row">
                <div class="col-6">
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <i class="fa-regular fa-square-plus"></i> Tambah Data Bidang
                        </div>
                        <div class="card-body">
                            <form action="proses-bidang.php" method="POST">
                                <div class="mb-3">
                                    <label for="proker" class="form-label ps-1">Program Kerja</label>
                                    <input type="text" class="form-control" id="proker" name="proker"
                                        placeholder="Nama Program Kerja" required>
                                </div>
                                <div class="mb-3">
                                    <label for="bidang" class="form-label ps-1">Nama Bidang</label>
                                    <select name="bidang" id="bidang" class="form-select" required>
                                        <option value="" selected>-- Pilih Bidang --</option>
                                        <option value="Umum">Umum</option>
                                        <option value="Perkaderan">Perkaderan</option>
                                        <option value="Asbo">Asbo</option>
                                        <option value="Pip">Pip</option>
                                        <option value="Kdi">Kdi</option>
                                        <option value="Advokasi">Advokasi</option>
                                        <option value="Ipmawati">Ipmawati</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="kabid" class="form-label ps-1">Ketua Bidang</label>
                                    <select name="kabid" id="kabid" class="form-select" required>
                                        <option value="" selected>-- Pilih Kabid --</option>
                                        <?php
                                        $queryPembina = mysqli_query($koneksi, "SELECT * FROM tbl_pembina");
                                        while ($dataPembina = mysqli_fetch_array($queryPembina)) { ?>
                                            <option value="<?= $dataPembina['nama'] ?>"><?= $dataPembina['nama'] ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary mt-3" name="simpan"><i
                                        class="fa-solid fa-floppy-disk"></i> Simpan</button>
                                <button type="reset" class="btn btn-danger mt-3" name="reset"><i
                                        class="fa-solid fa-x"></i> Reset</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <i class="fa-solid fa-list"></i> Data Program Kerja

                        </div>
                        <div class="dropdown" style="margin-top: -35px; margin-right: 5px;">
                        <button class="btn btn-sm btn-primary dropdown-toggle float-end me-2" type="button"
                            data-bs-toggle="dropdown">Cetak</button>
                        <ul class="dropdown-menu">
                            <li><button type="button" onclick="printDoc()" class="dropdown-item"><i
                                        class="fa-solid fa-magnifying-glass"></i> Data Bidang</button>
                            </li>
                        </ul>
                    </div>

                        <div class="card-body">
                            <table class="table table-hover table-striped table-light" id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th scope="col">No</th>
                                        <th scope="col">
                                            <center>Proker</center>
                                        </th>
                                        <th scope="col">
                                            <center>Bidang</center>
                                        </th>
                                        <th scope="col">
                                            <center>PJ</center>
                                        </th>
                                        <th scope="col">
                                            <center>Operasi</center>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    // Query dengan pengurutan berdasarkan proker A-Z
                                    $queryProker = mysqli_query($koneksi, "SELECT * FROM tbl_bidang ORDER BY proker ASC");
                                    while ($data = mysqli_fetch_array($queryProker)) { ?>
                                        <tr>
                                            <th scope="row"><?= $no++ ?></th>
                                            <td><?= $data['proker'] ?></td>
                                            <td><?= $data['bidang'] ?></td>
                                            <td><?= $data['kabid'] ?></td>
                                            <td align="center">
                                                <a href="edit-proker.php?id=<?= $data['id'] ?>"
                                                    class="btn btn-sm btn-warning ms-0" title="Update proker">
                                                    <i class="fa-solid fa-pen-fancy"></i>
                                                </a>
                                                <button type="button" data-id="<?= $data['id'] ?>" id="btnHapus"
                                                    class="btn btn-sm btn-danger me-0" title="Hapus proker">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!--  modal gae hapus data     -->
    <div class="modal" id="mdlHapus" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Anda yakin akan menghapus data ini?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <a href="" id="btnMdlHapus" class="btn btn-primary">Ya</a>
                </div>
            </div>
        </div>
    </div>


    <script>
        $(document).ready(function () {
            $(document).on('click', "#btnHapus", function () {
                $('#mdlHapus').modal('show');
                let id = $(this).data('id');
                $('#btnMdlHapus').attr('href', "hapus-proker.php?id=" + id);
            })


            setTimeout(function () {
                $('#added').fadeIn('slow');
            }, 300)
            setTimeout(function () {
                $('#added').fadeOut('slow');
            }, 3000)

            setTimeout(function () {
                $('#deleted').fadeIn('slow');
            }, 300)
            setTimeout(function () {
                $('#deleted').fadeOut('slow');
            }, 3000)

            setTimeout(function () {
                $('#updated').fadeIn('slow');
            }, 300)
            setTimeout(function () {
                $('#updated').fadeOut('slow');
            }, 3000)

            setTimeout(function () {
                $('#cancel').fadeIn('slow');
            }, 300)
            setTimeout(function () {
                $('#cancel').fadeOut('slow');
            }, 3000)

            setTimeout(function () {
                $('#cancelupdate').fadeIn('slow');
            }, 300)
            setTimeout(function () {
                $('#cancelupdate').fadeOut('slow');
            }, 3000)
        })


        function printDoc() {
            const myWindow = window.open("../report/r-bidang.php", "", "width=900,height=600,left=100");
        }
    
    </script>

    <?php

    require_once "../template/footer.php";


    ?>