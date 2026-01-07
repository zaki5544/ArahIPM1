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


$id = $_GET['id'];

$queryProker = mysqli_query($koneksi, "SELECT * FROM tbl_bidang WHERE id = $id");
$data = mysqli_fetch_array($queryProker);

?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4"> Update Data Bidang</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="bidang.php">Back</a></li>
            </ol>
            <div class="row">
                <div class="col-6">
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <i class="fa-solid fa-pen-to-square"></i> Edit Data Bidang
                        </div>
                        <div class="card-body">
                            <form action="proses-bidang.php" method="POST">
                                <input type="number" name="id" value="<?= $data['id'] ?>" hidden>
                                <div class="mb-3">
                                    <label for="proker" class="form-label ps-1">Program Kerja</label>
                                    <input type="text" class="form-control" id="proker" name="proker"
                                        placeholder="Nama Program Kerja" value="<?= $data['proker'] ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="bidang" class="form-label ps-1">Nama Bidang</label>
                                    <select name="bidang" id="bidang" class="form-select" required>
                                        <?php
                                        $bidang = ["Umum", "Perkaderan", "Asbo", "Pip", "Kdi", "Advokasi", "Ipmawati"];
                                        foreach ($bidang as $bdd) {
                                            if ($data['bidang'] == $bdd) { ?>
                                                <option value="<?= $bdd ?>" selected><?= $bdd ?></option>
                                            <?php } else { ?>
                                                <option value="<?= $bdd ?>" selected><?= $bdd ?></option>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="kabid" class="form-label ps-1">Ketua Bidang</label>
                                    <select name="kabid" id="kabid" class="form-select" required>
                                        <?php
                                        $queryKabid = mysqli_query($koneksi, "SELECT * FROM tbl_pembina");
                                        while ($dataKabid = mysqli_fetch_array($queryKabid)) {
                                            if ($data['kabid'] == $dataKabid['nama']) {
                                                ?>
                                                <option value="<?= $dataKabid['nama'] ?>" selected><?= $dataKabid['nama'] ?>
                                                </option>
                                            <?php } else { ?>
                                                <option value="<?= $dataKabid['nama'] ?>"><?= $dataKabid['nama'] ?></option>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary mt-3" name="update"><i
                                        class="fa-solid fa-pen-to-square"></i> Update</button>
                                <a hrfe="bidang.php" class="btn btn-danger mt-3"><i class="fa-solid fa-x"></i>
                                    Cancel</a>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <i class="fa-solid fa-list"></i> Data Program Kerja
                        </div>
                        <div class="card-body">
                            <table class="table table-hover" id="datatablesSimple">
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
                                    ?>
                                    <tr>
                                        <th scope="row"><?= $no ?></th>
                                        <td><?= $data['proker'] ?></td>
                                        <td><?= $data['bidang'] ?></td>
                                        <td><?= $data['kabid'] ?></td>
                                        <td align="center">
                                            <div class="d-flex justify-content-center align-items-center p-0">
                                                <button type="button"
                                                    class="btn btn-sm btn-warning rounded-2 px-2 py-1">Updating..</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>


    <?php

    require_once "../template/footer.php";


    ?>