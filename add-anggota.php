<?php

session_start();

if (!isset($_SESSION["ssLogin"])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../config.php";
$title = "Tambah Anggota - PRIPMSMAMSATU";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

$queryNba = mysqli_query($koneksi, "SELECT max(nba) as maxnba FROM tbl_anggota");
$data = mysqli_fetch_array($queryNba);
$maxnba = $data["maxnba"];

$noUrut = (int) substr($maxnba, 3, 3);
$noUrut++;
$maxnba = "NBA-" . sprintf("%03s", $noUrut);

?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Tambah Anggota</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="anggota.php">Anggota</a></li>
                <li class="breadcrumb-item active">Tambah Anggota</li>
            </ol>
            <form action="proses-anggota.php" method="POST" enctype="multipart/form-data">
                <div class="card mb-3">
                    <div class="card-header">
                        <span class="h5 my-2"><i class="fa-solid fa-user-plus"></i> Tambah Anggota</span>
                        <button type="submit" name="simpan" class="btn btn-primary float-end"><i
                                class="fa-regular fa-floppy-disk"></i> Simpan</button>
                        <button type="reset" name="reset" class="btn btn-danger float-end me-2"><i
                                class="fa-solid fa-xmark"></i> Reset</button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-8">
                                <div class="mb-3 row">
                                    <label for="nba" class="col-sm-2 col-form-label">NBA</label>
                                    <label for="nba" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -50px;">
                                        <input type="text" name="nba" class="form-control-plaintext border-bottom ps-2" id="nba" value="<?= $maxnba ?>" placeholder="Isi sesuai NBA di KTA" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="nama" class="col-sm-2 col-form-label">Nama</label>
                                    <label for="nba" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -50px;">
                                    <textarea name="nama" id="nba" cols="5" rows="1"
                                    placeholder="Nama lengkap" class="form-control" required></textarea>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="kelas" class="col-sm-2 col-form-label">Kelas</label>
                                    <label for="nba" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -50px;">
                                        <select name="kelas" id="kelas" class="form-select border-0 border-bottom"
                                            required>
                                            <option selected>--Pilih Kelas--</option>
                                            <option value="X">X</option>
                                            <option value="XI SAINTEK">XI SAINTEK</option>
                                            <option value="XII SAINTEK">XII SAINTEK</option>
                                            <option value="XI SOSHUM">XI SOSHUM</option>
                                            <option value="XII SOSHUM">XII SOSHUM</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="bidang" class="col-sm-2 col-form-label">Bidang</label>
                                    <label for="nba" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -50px;">
                                        <select name="bidang" id="bidang" class="form-select border-0 border-bottom"
                                            required>
                                            <option selected>--Pilih Bidang--</option>
                                            <option value="Umum">Umum</option>
                                            <option value="Perkaderan">Perkaderan</option>
                                            <option value="Advokasi">Advokasi</option>
                                            <option value="Pip">Pip</option>
                                            <option value="Asbo">Asbo</option>
                                            <option value="Kdi">Kdi</option>
                                            <option value="Ipmawati">Ipmawati</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="angkatan" class="col-sm-2 col-form-label">Angkatan</label>
                                    <label for="nba" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -50px;">
                                        <textarea name="angkatan" id="angkatan" cols="30" rows="1"
                                            placeholder="angkatan siswa" class="form-control" required></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4 text-center px-5">
                                <img src="../asset/image/default.jpg" alt="" class="mb-3" width="40%">
                                <input type="file" name="image" class="form-control form-control-sm">
                                <small class="text-dark">Pilih foto png, jpg, atau jpeg max 1 Mb</small>
                                <div><small class="text-dark">width = height</small></div>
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