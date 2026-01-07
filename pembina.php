<?php

session_start();

if (!isset($_SESSION["ssLogin"])) {
    header("Location:../auth/login.php");
    exit();
}

require_once "../config.php";
$title = "PEMBINA - PRIPMSMAMSATU";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";


if (isset($_GET['msg'])) {
    $msg = $_GET['msg'];
} else {
    $msg = "";
}

$alert = '';
if ($msg == 'deleted') {
    $alert = '<div class="alert alert-success alert-dismissible" style="display: none;" id="deleted" role="alert">
    <i class="fa-solid fa-circle-check"></i> Delete data Pembina/kabid berhasil ..
 </div>';
}
if ($msg == 'updated') {
    $alert = '<div class="alert alert-success alert-dismissible" style="display: none;" id="updated" role="alert">
    <i class="fa-solid fa-circle-check"></i> Update data Pembina/kabid berhasil ..
 </div>';
}
if ($msg == 'cancel') {
    $alert = '<div class="alert alert-danger alert-dismissible" style="display: none;" id="cancel" role="alert">
    <i class="fa-solid fa-xmark"></i> Data Pembina/kabid gagal diperbaharui, NBM/NBA SUDAH ADA ..
 </div>';
}


?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Penanggung Jawab</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item active">Penanggung jawab</li>
            </ol>
            <?php if ($msg != "") {
                echo $alert;
            } ?>
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <i class="fa-regular fa-rectangle-list"></i> Data Pembina/Ketua Bidang
                    <a href="<?= $main_url ?>pembina/add-pembina.php" class="btn btn-sm btn-primary float-end"><i
                            class="fa-solid fa-user-plus"></i> Tambah PJ</a>
                </div>
                <div class="card-body">
                    <table class="table table-hover table-striped table-light" id="datatablesSimple">
                        <thead>
                            <tr>
                                <th scope="col">
                                    <center>No</center>
                                </th>
                                <th scope="col">
                                    <center>Foto</center>
                                </th>
                                <th scope="col">
                                    <center>NBM</center>
                                </th>
                                <th scope="col">
                                    <center>Nama</center>
                                </th>
                                <th scope="col">
                                    <center>Nohp</center>
                                </th>
                                <th scope="col">
                                    <center>Pendidikan</center>
                                </th>
                                <th scope="col">
                                    <center>Alamat</center>
                                </th>
                                <th scope="col">
                                    <center>Operasi</center>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            // Query dengan pengurutan berdasarkan nama A-Z
                            $queryPembina = mysqli_query($koneksi, "SELECT * FROM tbl_pembina ORDER BY nama ASC");
                            while ($data = mysqli_fetch_array($queryPembina)) {
                                ?>
                                <tr>
                                    <th scope="row"><?= $no++ ?></th>
                                    <td align="center">
                                        <img src="../asset/image/<?= $data['foto'] ?>" class="rounded-circle ms-4"
                                            width="60px" alt="">
                                    </td>
                                    <td><?= $data['nbm'] ?></td>
                                    <td><?= $data['nama'] ?></td>
                                    <td><?= $data['nohp'] ?></td>
                                    <td><?= $data['pendidikan'] ?></td>
                                    <td><?= $data['alamat'] ?></td>
                                    <td align="center">
                                        <a href="edit-pembina.php?id=<?= $data['id'] ?>" class="btn btn-sm btn-warning ms-2"
                                            title="Update pembina">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger ms-2" id="btnHapus"
                                            title="Hapus pembina" data-id="<?= $data['id'] ?>"
                                            data-foto="<?= $data['foto'] ?>">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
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
                let idPembina = $(this).data('id');
                let fotoPembina = $(this).data('foto');
                $('#btnMdlHapus').attr("href", "hapus-pembina.php?id=" + idPembina + "&foto=" + fotoPembina);
            })
        })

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

    </script>



    <?php

    require_once "../template/footer.php";

    ?>