<?php

session_start();

if (!isset($_SESSION["ssLogin"])) {
    header("location: ../auth/login.php");
    exit();
}

require_once "../config.php";
$title = "Data Proker - PRIPMSMAMSATU";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Program kerja</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item active">Proker</li>
            </ol>
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fa-solid fa-list-ul"></i> Data Program Kerja
                    <a href="nilai-proker.php" class="btn btn-sm btn-primary float-end ms-1"><i
                            class="fa-solid fa-plus"></i> Tambah Data</a>
                    <div class="dropdown" style="margin-top: -30px;">
                        <button class="btn btn-sm btn-primary dropdown-toggle float-end" type="button"
                            data-bs-toggle="dropdown">Cetak</button>
                        <ul class="dropdown-menu">
                            <li>
                                <button type="button" onclick="printDoc()" class="dropdown-item"><i class="fa-solid fa-magnifying-glass"></i> Hasil Laporan Program Kerja</button>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-hover table-striped table-light" id="datatablesSimple">
                        <thead>
                            <tr>
                                <th scope="col">
                                    <center>No Proker</center>
                                </th>
                                <th scope="col">
                                    <center>NBA</center>
                                </th>
                                <th scope="col">
                                    <center>Bidang</center>
                                </th>
                                <th scope="col">
                                    <center>RAPBS Terendah</center>
                                </th>
                                <th scope="col">
                                    <center>RAPBS Tertinggi</center>
                                </th>
                                <th scope="col">
                                    <center>RAPBS Rata-rata</center>
                                </th>
                                <th scope="col">
                                    <center>Hasil Akhir</center>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $queryProker = mysqli_query($koneksi, "SELECT * FROM tbl_proker");
                            while ($data = mysqli_fetch_array($queryProker)) {
                                ?>
                                <tr>
                                    <td><?= $data['no_proker'] ?></td>
                                    <td><?= $data['nba'] ?></td>
                                    <td><?= $data['bidang'] ?></td>
                                    <td align="center"><?= $data['rapbs_terendah'] ?></td>
                                    <td align="center"><?= $data['rapbs_tertinggi'] ?></td>
                                    <td align="center"><?= $data['rapbs_rata2'] ?></td>
                                    <td>
                                        <?php
                                        if ($data['hasil_akhir'] == 'ACC') { ?>
                                            <button type="button"
                                                class="btn btn-success btn-sm rounded-2 col-10 fw-bold text-uppercase ms-2"><?= $data['hasil_akhir'] ?></button>
                                        <?php } else { ?>
                                            <button type="button"
                                                class="btn btn-danger btn-sm rounded-2 col-10 fw-bold text-uppercase ms-2"><?= $data['hasil_akhir'] ?></button>
                                        <?php }
                                        ?>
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
            const myWindow = window.open("../report/r-proker.php", "", "width=900,height=600,left=100");
        }
    </script>





    <?php
    require_once "../template/footer.php";
    ?>