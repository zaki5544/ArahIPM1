<?php

session_start();

if (!isset($_SESSION["ssLogin"])) {
    header("location: ../auth/login.php");
    exit();
}

require_once "../config.php";
$title = "Nilai Proker - PRIPMSMAMSATU";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

if (isset($_GET['msg']) && isset($_GET['nba'])) {
    $msg = $_GET['msg'];
    $nba = $_GET['nba'];
} else {
    $msg = "";
    $nba = "";
}

$alert = '';
if ($msg == 'ACC') {
    $alert = '<div class="alert alert-success alert-dismissible" style="display: none;" id="ACC" role="alert">
    <i class="fa-solid fa-circle-check"></i> SELAMAT.. LAPORAN DANA PROKER DARI ANGGOTA : ' . $nba . ' berhasil di acc
 </div>';
}
if ($msg == 'HARAP MELAPOR') {
    $alert = '<div class="alert alert-danger alert-dismissible" style="display: none;" id="HARAPMELAPOR" role="alert">
    <i class="fa-solid fa-xmark"></i> LAPORAN DANA PROKER DARI ANGGOTA : ' . $nba . ' masih di pertimbangkan
 </div>';
}

$queryNoProker = mysqli_query($koneksi, "SELECT max(no_proker) as maxno FROM tbl_proker");
$data = mysqli_fetch_array($queryNoProker);
$maxno = $data['maxno'];

$noUrut = (int) substr($maxno, 1, 2);
$noUrut++;
$maxno = "PROKER-" . sprintf("%03s", $noUrut);

?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <div class="row">
                <div class="col-7">
                    <h1 class="mt-4">Nilai Program Kerja</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="proker.php">Proker</a></li>
                        <li class="breadcrumb-item active">Nilai Proker</li>
                    </ol>
                </div>
            </div>
            <?php if ($msg !== "") {
                echo $alert;
            } ?>
            <form action="proses-proker.php" method="POST">
                <div class="row">
                    <div class="col-4">
                        <div class="card">
                            <div class="card-header">
                                <i class="fa-solid fa-plus"></i> Data Ketua Pelaksana
                            </div>
                            <div class="card-body">
                                <div class="input-group mb-2">
                                    <span class="input-group-text"><i class="fa-solid fa-rotate fa-sm"></i></span>
                                    <input type="text" name="noProker" value="<?= $maxno ?>" class="form-control bg-transparent" placeholder="PROKER-000" required>
                                </div>
                                <div class="input-group mb-2">
                                    <span class="input-group-text"><i
                                            class="fa-solid fa-calendar-days fa-sm"></i></span>
                                    <input type="date" name="tgl" class="form-control" required>
                                </div>
                                <div class="input-group mb-2">
                                    <span class="input-group-text"><i class="fa-solid fa-user fa-sm"></i></span>
                                    <select name="nba" id="nba" class="form-select" required>
                                        <option value="">-- Pilih Anggota --</option>
                                        <?php
                                        $queryAnggota = mysqli_query($koneksi, "SELECT * FROM tbl_anggota");
                                        while ($data = mysqli_fetch_array($queryAnggota)) { ?>
                                            <option value="<?= $data['nba'] ?>"><?= $data['nba'] . '-' . $data['nama'] ?>
                                            </option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="input-group mb-2">
                                    <span class="input-group-text"><i class="fa-solid fa-users-line fa-sm"></i></span>
                                    <select name="bidang" id="bidang" class="form-select" required>
                                        <option value="">-- Bidang --</option>
                                        <option value="Umum">Umum</option>
                                        <option value="Pip">PIP</option>
                                        <option value="Perkaderan">Perkaderan</option>
                                        <option value="Kdi">KDI</option>
                                        <option value="Asbo">ASBO</option>
                                        <option value="Advokasi">Advokasi</option>
                                        <option value="Ipmawati">Ipmawati</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="card-body border mt-2 mb-3 rounded">
                            <div class="input-group mb-2">
                                <span class="input-group-text col-2 ps-2 fw-bold">Sum</i></span>
                                <input type="text" name="sum" class="form-control" placeholder="Total RAPBS"
                                    id="total_rapbs" required readonly>
                            </div>
                            <div class="input-group mb-2">
                                <span class="input-group-text col-2 ps-2 fw-bold">Min</i></span>
                                <input type="text" name="min" class="form-control" placeholder="RAPBS Terendah"
                                    id="rapbs_terendah" required readonly>
                            </div>
                            <div class="input-group mb-2">
                                <span class="input-group-text col-2 ps-2 fw-bold">Max</i></span>
                                <input type="text" name="max" class="form-control" placeholder="RAPBS Tertinggi"
                                    id="rapbs_tertinggi" required readonly>
                            </div>
                            <div class="input-group mb-2">
                                <span class="input-group-text col-2 ps-2 fw-bold">Avg</i></span>
                                <input type="text" name="avg" class="form-control" placeholder="RAPBS Rata-rata"
                                    id="rapbs_rata2" required readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="card">
                            <div class="card-header">
                                <i class="fa-solid fa-list-ul"></i> Input RAPBS Proker
                                <button type="submit" name="simpan" class="btn btn-sm btn-primary float-end"><i
                                        class="fa-regular fa-floppy-disk"></i> Simpan</button>
                                <button type="reset" name="reset" class="btn btn-sm btn-danger float-end me-2"><i
                                        class="fa-solid fa-trash-can"></i> Reset</button>
                            </div>
                            <div class="card-body">
                                <table class="table table-hover table-bordered table-striped table-light">
                                    <thead>
                                        <tr>
                                            <th>
                                                <center>No</center>
                                            </th>
                                            <th scope="col">
                                                <center>Proker</center>
                                            </th>
                                            <th scope="col">
                                                <center>Bidang</center>
                                            </th>
                                            <th scope="col" style="width: 60%">
                                                <center>RAPBS Proker</center>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody id="perbidang">

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>


    <script>
        const bidang = document.getElementById('bidang');
        const prokerPerbidang = document.getElementById('perbidang');

        bidang.addEventListener('change', function () {
            let ajax = new XMLHttpRequest();

            ajax.onreadystatechange = function () {
                if (ajax.readyState == 4 && ajax.status == 200) {
                    prokerPerbidang.innerHTML = ajax.responseText;
                }
            }

            ajax.open('GET', 'ajax-proker.php?bidang=' + bidang.value, true);
            ajax.send();
        })

        const total = document.getElementById('total_rapbs');
        const minValue = document.getElementById('rapbs_terendah');
        const maxValue = document.getElementById('rapbs_tertinggi');
        const average = document.getElementById('rapbs_rata2');

        function fnhitung() {
            let rapbsProker = document.getElementsByClassName('rapbs');

            let totalRapbs = 0;
            let listRapbs = [];
            for (let i = 0; i < rapbsProker.length; i++) {
                totalRapbs = parseInt(totalRapbs) + parseInt(rapbsProker[i].value);
                total.value = totalRapbs;

                listRapbs.push(rapbsProker[i].value);

                listRapbs.sort(function (a, b) {
                    return a - b
                });

                minValue.value = listRapbs[0];
                maxValue.value = listRapbs[listRapbs.length - 1];
                average.value = Math.round(totalRapbs / listRapbs.length);
            }
        }

        $(document).ready(function () {
            setTimeout(function () {
                $('#ACC').fadeIn('slow');
            }, 300)
            setTimeout(function () {
                $('#ACC').fadeOut('slow');
            }, 3000)
            
            setTimeout(function () {
                $('#HARAPMELAPOR').fadeIn('slow');
            }, 300)
            setTimeout(function () {
                $('#HARAPMELAPOR').fadeOut('slow');
            }, 3000)
        
            
        })
    </script>




    <?php

    require_once "../template/footer.php";

    ?>