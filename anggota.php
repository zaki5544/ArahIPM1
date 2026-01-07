<?php

session_start();

if (!isset($_SESSION["ssLogin"])) {
    header("location: ../auth/login.php");
    exit();
}

require_once "../config.php";
$title = "Anggota - PRIPMSMAMSATU";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Anggota</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item active">Anggota</li>
            </ol>
            <div class="card mb-3">
                <div class="card-header bg-light">
                    <span class="h6 my-2"><i class="fa-solid fa-list"></i> Data Anggota</span>
                    <a href="<?= $main_url ?>anggota/add-anggota.php" class="btn btn-sm btn-primary float-end"><i
                            class="fa-solid fa-user-plus"></i> Tambah Anggota</a>

                    <div class="dropdown" style="margin-top: -30px;">
                        <button class="btn btn-sm btn-primary dropdown-toggle float-end me-2" type="button"
                            data-bs-toggle="dropdown">Cetak</button>
                        <ul class="dropdown-menu">
                            <li><button type="button" onclick="printDoc()" class="dropdown-item"><i
                                        class="fa-solid fa-magnifying-glass"></i> Data Anggota</button>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-hover table-striped table-light" id="datatablesSimple">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">
                                    <center>Foto</center>
                                </th>
                                <th scope="col">
                                    <center>NBA</center>
                                </th>
                                <th scope="col">
                                    <center>Nama</center>
                                </th>
                                <th scope="col">
                                    <center>Kelas</center>
                                </th>
                                <th scope="col">
                                    <center>Bidang</center>
                                </th>
                                <th scope="col">
                                    <center>Angkatan</center>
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
                            $queryAnggota = mysqli_query($koneksi, "SELECT * FROM tbl_anggota ORDER BY nama ASC");
                            while ($data = mysqli_fetch_array($queryAnggota)) { ?>
                                <tr>
                                    <th scope="row"><?= $no++ ?></th>
                                    <td align="center">
                                        <img src="../asset/image/<?= $data['foto'] ?>" class="rounded-circle ms-3"
                                            alt="foto siswa" width="60px">
                                    </td>
                                    <td><?= $data['nba'] ?></td>
                                    <td><?= $data['nama'] ?></td>
                                    <td><?= $data['kelas'] ?></td>
                                    <td><?= $data['bidang'] ?></td>
                                    <td><?= $data['angkatan'] ?></td>
                                    <td align="center">
                                        <a href="edit-anggota.php?nba=<?= $data['nba'] ?>"
                                            class="btn btn-sm btn-warning ms-2" title="Update Anggota">
                                            <i class="fa-solid fa-pen-fancy"></i>
                                        </a>
                                        <a href="hapus-anggota.php?nba=<?= $data['nba'] ?>&foto=<?= $data['foto'] ?>"
                                            class="btn btn-sm btn-danger ms-2" title="Hapus Anggota"
                                            onclick="return confirm('Anda YAKIN akan menghapus data ini ??')">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script>
        function printDoc() {
            const myWindow = window.open("../report/r-anggota.php", "", "width=900,height=600,left=100");
        }
    </script>





    <?php

    require_once "../template/footer.php";

    ?>