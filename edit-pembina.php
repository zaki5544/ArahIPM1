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

$id = $_GET['id'];

$queryPembina = mysqli_query($koneksi, "SELECT * FROM tbl_pembina WHERE id = $id");
$data = mysqli_fetch_array($queryPembina);


?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Update Pembina</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="pembina.php">Pembina</a></li>
                <li class="breadcrumb-item active">Update Pembina</li>
            </ol>
            <form action="proses-pembina.php" method="POST" enctype="multipart/form-data">
                <div class="card">
                    <div class="card-header">
                        <span class="h5 my-2"><i class="fa-solid fa-pen-to-square"></i> Update Pembina</span>
                        <button type="submit" name="update" class="btn btn-primary float-end"><i
                                class="fa-regular fa-floppy-disk"></i> Update</button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-8">
                                <input type="hidden" name="id" value="<?= $data['id'] ?>">
                                <div class="mb-3 row">
                                    <label for="nbm" class="col-sm-2 col-form-label">NBM</label>
                                    <label for="nbm" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -40px;">
                                        <input type="text" name="nbm" pattern="[0-9]{6,}" title="minimal 6 angka"
                                            class="form-control ps-2 border-0 border-bottom" value="<?= $data['nbm'] ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="nama" class="col-sm-2 col-form-label">Nama</label>
                                    <label for="nama" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -40px;">
                                        <input type="text" name="nama" class="form-control ps-2 border-0 border-bottom" value="<?= $data['nama'] ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="nohp" class="col-sm-2 col-form-label">Nohp</label>
                                    <label for="nohp" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -40px;">
                                        <input type="text" name="nohp" pattern="[0-9]{8,}" title="minimal 8 angka"
                                            class="form-control ps-2 border-0 border-bottom" value="<?= $data['nohp'] ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="pendidikan" class="col-sm-2 col-form-label">Pendidikan</label>
                                    <label for="pendidikan" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -40px;">
                                        <select name="pendidikan" id="pendidikan"
                                            class="form-select border-0 border-bottom" required>
                                            <?php 
                                            $pendidikan = ['SMP', 'SMA', 'S1', 'S2', 'S3'];
                                            foreach($pendidikan as $pdd){
                                                if ($data['pendidikan'] == $pdd) { ?>
                                                    <option value="<?= $pdd ?>" selected><?= $pdd ?></option>
                                                <?php } else { ?>
                                                    <option value="<?= $pdd ?>"><?= $pdd ?></option>
                                                <?php 
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="alamat" class="col-sm-2 col-form-label">Alamat</label>
                                    <label for="alamat" class="col-sm-1 col-form-label">:</label>
                                    <div class="col-sm-9" style="margin-left: -40px;">
                                        <textarea name="alamat" id="alamat" cols="6" rows="2"
                                            placeholder="Alamat lengkap" class="form-control" required><?= $data['alamat'] ?></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4 text-center px-5">
                                <input type="hidden" name="fotoLama" value="<?= $data['foto'] ?>">
                                <img src="../asset/image/<?= $data['foto'] ?>" class="mb-3 rounded-circle" width="40%" alt="">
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


    <?php

    require_once "../template/footer.php";

    ?>