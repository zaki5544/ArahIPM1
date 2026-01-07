<?php

session_start();

if (!isset($_SESSION["ssLogin"])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../config.php";
$title = "Update Anggota - PRIPMSMAMSATU";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

$nba = $_GET['nba'];

$anggota = mysqli_query($koneksi, "SELECT * FROM tbl_anggota WHERE nba = '$nba'" );
$data = mysqli_fetch_array($anggota);

?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Update Anggota</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="anggota.php">Anggota</a></li>
                <li class="breadcrumb-item active">Update Anggota</li>
            </ol>
            <form action="proses-anggota.php" method="POST" enctype="multipart/form-data">
                <div class="card">
                    <div class="card-header">
                        <span class="h5 my-2"><i class="fa-solid fa-pen-to-square"></i> Update Anggota</span>
                        <button type="submit" name="update" class="btn btn-primary float-end"><i
                                class="fa-regular fa-floppy-disk"></i> Update</button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-8">
                                <div class="mb-3 row">
                                    <label for="nba" class="col-sm-2 col-form-label">NBA</label>
                                    <label for="nba" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -50px;">
                                        <input type="text" name="nba" readonly
                                            class="form-control-plaintext border-bottom ps-2" id="nba"
                                            value="<?= $nba ?>">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="nama" class="col-sm-2 col-form-label">Nama</label>
                                    <label for="nba" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -50px;">
                                        <input type="text" name="nama" required
                                            class="form-control border-0 border-bottom ps-2" 
                                            id="nama" value="<?= $data['nama'] ?>">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="kelas" class="col-sm-2 col-form-label">Kelas</label>
                                    <label for="nba" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -50px;">
                                        <select name="kelas" id="kelas" class="form-select border-0 border-bottom"
                                            required>
                                            <?php
                                            $kelas = ["X", "XI SAINTEK", "XII SAINTEK", "XI SOSHUM", "XII SOSHUM"];
                                            foreach($kelas as $kls) { 
                                                if ($data['kelas'] == $kls) { ?>
                                                    <option value="<?= $kls ?>" selected><?= $kls ?></option>
                                                <?php } else { ?>
                                                    <option value="<?= $kls ?>"><?= $kls ?></option>
                                                <?php }
                                                } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="bidang" class="col-sm-2 col-form-label">Bidang</label>
                                    <label for="nba" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -50px;">
                                        <select name="bidang" id="bidang" class="form-select border-0 border-bottom"
                                            required>
                                            <?php
                                            $bidang = ["Umum", "Perkaderan", "Advokasi", "Pip", "Asbo", "Kdi", "Ipmawati"];
                                            foreach($bidang as $bdg) { 
                                                if ($data['bidang'] == $bdg) { ?>
                                                    <option value="<?= $bdg ?>" selected><?= $bdg ?></option>
                                                <?php } else { ?>
                                                    <option value="<?= $bdg ?>"><?= $bdg ?></option>
                                                <?php }
                                                } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="angkatan" class="col-sm-2 col-form-label">Angkatan</label>
                                    <label for="nba" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -50px;">
                                        <textarea name="angkatan" id="angkatan" cols="30" rows="1"
                                            placeholder="angkatan siswa" class="form-control" required><?= $data['angkatan'] ?></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4 text-center px-5">
                                <input type="hidden" name="fotoLama" value="<?= $data['foto'] ?>">
                                <img src="../asset/image/<?= $data['foto'] ?>" alt="" class="mb-3 rounded-circle" width="40%">
                                <input type="file" name="image" class="form-control form-control-sm">
                                <small class="text-secondary">Pilih foto png, jpg, atau jpeg max 1 Mb</small>
                                <div><small class="text-secondary">width = height</small></div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <?php

    require_once "../template/footer.php";

    ?>