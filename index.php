<?php


session_start();

if (!isset($_SESSION["ssLogin"])) {
    header("Location: auth/login.php");
    exit;
}

require_once "config.php";

$title = "Dashboard - PR IPM SMAMSATU";
require_once "template/header.php";
require_once "template/navbar.php";
require_once "template/sidebar.php";



$queryAnggota = mysqli_query($koneksi, "SELECT * FROM tbl_anggota");
$jmlAnggota = mysqli_num_rows($queryAnggota);

$queryPimpinan = mysqli_query($koneksi, "SELECT * FROM tbl_pembina");
$jmlPimpinan = mysqli_num_rows($queryPimpinan);

$queryBidang = mysqli_query($koneksi, "SELECT * FROM tbl_bidang");
$jmlBidang = mysqli_num_rows($queryBidang);

$accProker = mysqli_query($koneksi, "SELECT * FROM tbl_proker WHERE hasil_akhir = 'ACC'");
$jmlAcc = mysqli_num_rows($accProker);

$nba = array();
$total = array();
while ($data = mysqli_fetch_array($accProker)) {
    $nba[] = $data['nba'];
    $total[] = $data['total_rapbs'];
}

$queryAngg = mysqli_query($koneksi, "SELECT angkatan, COUNT(*) as jumlah FROM tbl_anggota GROUP BY angkatan");

$angkatan = array();
$jumlah = array();

while ($data = mysqli_fetch_array($queryAngg)) {
    $angkatan[] = $data['angkatan'];
    $jumlah[] = $data['jumlah'];
}

?>
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">DASHBOARD</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Home</li>
            </ol>
            <div class="row">
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-primary text-white mb-4">
                        <div class="card-body">Jumlah anggota</div>
                        <div class="card-footer d-flex align-items-center justify-content-between">
                            <a class="small text-white stretched-link" href="#"><?= $jmlAnggota . ' Orang ' ?></a>
                            <div class="small text-white"><i class="fa-solid fa-person"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-warning text-white mb-4">
                        <div class="card-body">Jumlah Pimpinan</div>
                        <div class="card-footer d-flex align-items-center justify-content-between">
                            <a class="small text-white stretched-link" href="#"><?= $jmlPimpinan . ' Orang ' ?></a>
                            <div class="small text-white"><i class="fa-solid fa-person"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-success text-white mb-4">
                        <div class="card-body">Jumlah Program</div>
                        <div class="card-footer d-flex align-items-center justify-content-between">
                            <a class="small text-white stretched-link" href="#"><?= $jmlBidang . ' Program ' ?></a>
                            <div class="small text-white"><i class="fa-solid fa-book"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-danger text-white mb-4">
                        <div class="card-body">Jumlah Proker Terlaksana</div>
                        <div class="card-footer d-flex align-items-center justify-content-between">
                            <a class="small text-white stretched-link" href="#"><?= $jmlAcc . ' Proker ' ?></a>
                            <div class="small text-white"><i class="fa-solid fa-list-check"></i></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-6">
                    <div class="card mb-4 bg-secondary">
                        <div class="card-header bg-light">
                            <i class="fas fa-chart-area me-1"></i>
                            Anggota di setiap angkatan
                        </div>
                        <div class="card-body"><canvas id="myAreaChart" width="100%" height="50"></canvas></div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="card mb-4 bg-secondary">
                        <div class="card-header bg-light">
                            <i class="fas fa-chart-bar me-1"></i>
                            Perkembangan Proker yang Terselenggara
                        </div>
                        <div class="card-body"><canvas id="myBarChart" width="100%" height="50"></canvas></div>
                    </div>
                </div>
            </div>
            <div class="card mb-5">
                <div class="card-header bg-light">
                    <i class="fa-solid fa-users"></i>
                    Anggota
                </div>
                <div class="card-body">
                    <table class="table table-hover table-striped table-light" id="datatablesSimple">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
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
                                    <td><?= $data['nba'] ?></td>
                                    <td><?= $data['nama'] ?></td>
                                    <td><?= $data['kelas'] ?></td>
                                    <td><?= $data['bidang'] ?></td>
                                    <td><?= $data['angkatan'] ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-20">
                    <div class="card mb-4">
                        <div class="card-header bg-secondary">
                            <i class="fa-regular fa-newspaper"></i>
                            Berita Terbaru
                        </div>
                        <div class="card-body mb-3">
                            <h5 class="card-title text-center mb-3"><img src="asset/image/Logo_IPM.png" alt="Logo" class="me-1" style="width: 30px; height: 40px;"> PR IPM SMAMSATU NEWS <img
                                    src="asset/image/smam.png" alt="Logo" class="me-1"
                                    style="width: 40px; height: 40px;"></h5>
                            <ul class="list-group">
                                <li class="list-group-item bg-secondary text-center">
                                    🏅 <a href="https://www.instagram.com/ipmsmam1gresik/p/DFbfiO8yaNp/?img_index=1">🤝✨
                                        Bersama, Kita Berdaya ✨🤝</a> – 39 Januari 2025
                                </li>
                                <li class="list-group-item text-center">
                                    📚 <a
                                        href="https://pwmu.co/390814/11/26/peringati-hari-guru-nasional-siswa-smamsatu-gresik-ungkapkan-rasa-terima-kasih-dengan-bunga-dan-puisi/">Peringati
                                        Hari Guru Nasional, Siswa Smamsatu Gresik Ungkapkan Rasa Terima Kasih dengan
                                        Bunga</a> – 24 November 2024
                                </li>
                                <li class="list-group-item text-center bg-secondary">
                                    🏅 <a
                                        href="https://www.gresiksatu.com/belajar-ke-eropa-siswa-smamsatu-gresik-jejakkan-langkah-di-goethe-university-frankfurt-jerman/">Siswa
                                        Smamsatu Gresik Jejakkan Langkah di Goethe University
                                        Frankfurt Jerman</a> – 19 November 2024
                                </li>
                                <li class="list-group-item text-center">
                                    📚 <a
                                        href="https://sabdanews.com/siswi-smamsatu-gresik-peraih-3-medali-emas-pon-xxi-pulang-disambut-meriah/">3
                                        Medali emas PON</a> – 24 September 2024
                                </li>
                                <li class="list-group-item text-center bg-secondary">
                                    🎉 <a
                                        href="https://pwmu.co/389459/11/19/best-practice-smamsatu-gresik-mendapat-juara-di-ajang-ffu-ke-viii/">SMAMSATU
                                        Gresik di ajang FFU Ke-VIII</a> – 19 November 2024
                                </li>
                                <li class="list-group-item text-center">
                                    🌱 <a href="https://www.instagram.com/p/DCa7yURJQGU/">Kegiatan Bulan Bahasa 2k24</a>
                                    – 28 Oktober 2024
                                </li>
                                <li class="list-group-item text-center bg-secondary">
                                    🏆 <a href="https://www.instagram.com/p/DCEeElcPUAM/">🏕️ Latihan
                                        Dasar Kepemimpinan Siswa 2024🏕️</a> – 7 November 2024
                                </li>
                                <li class="list-group-item text-center">
                                    🤝 <a href="https://www.instagram.com/p/C_XN3tmvdiY/">🏆 Pengumuman Pemenang Lomba
                                        Semarak Kemerdekaan 2024 🏆</a> – 1 September 2024
                                </li>
                                <li class="list-group-item text-center bg-secondary">
                                    🤝 <a href="https://www.instagram.com/p/C9Z2iQpPh2j/">🏆 Fortasi SMAMSATU 2024
                                        🏆</a> – 14 Juli 2024
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-8 mx-auto">
                    <div class="card mb-4 bg-secondary">
                        <div class="card-header bg-light p-2"><i class="fas fa-chart-area me-2"></i> Feedback</div>
                        <div class="card-footer bg-secondary">
                            <textarea id="commentBox" class="form-control mt-2" rows="2" placeholder="Tulis komentar..."></textarea>
                            <button id="submitComment" class="btn btn-primary mt-3 ms-1">Kirim</button>
                            <div id="commentSection" class="mt-3">
                                <h6>Komentar:</h6>
                                <ul id="commentList" class="list-group"></ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                function loadComments() {
                    fetch("ambil_komentar.php")
                        .then(response => response.json())
                        .then(data => {
                            let commentList = document.getElementById("commentList");
                            commentList.innerHTML = "";
                            data.forEach(comment => {
                                let listItem = document.createElement("li");
                                listItem.className = "list-group-item d-flex justify-content-between align-items-center";
                                listItem.innerHTML = `
                        <span>${comment.komentar}</span>
                        <button class="btn btn-danger btn-sm" onclick="deleteComment(${comment.id})">Hapus</button>
                    `;
                                commentList.appendChild(listItem);
                            });
                        });
                }

                document.getElementById("submitComment").addEventListener("click", function () {
                    let commentBox = document.getElementById("commentBox");
                    let komentar = commentBox.value.trim();

                    if (komentar !== "") {
                        fetch("simpan_komentar.php", {
                            method: "POST",
                            headers: { "Content-Type": "application/x-www-form-urlencoded" },
                            body: `komentar=${komentar}`
                        }).then(() => {
                            commentBox.value = "";
                            loadComments();
                        });
                    }
                });

                function deleteComment(id) {
                    fetch("hapus_komentar.php", {
                        method: "POST",
                        headers: { "Content-Type": "application/x-www-form-urlencoded" },
                        body: `id=${id}`
                    }).then(() => {
                        loadComments();
                    });
                }

                loadComments();
            </script>
    </main>



    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>

    <script>
        // Set new default font family and font color to mimic Bootstrap's default styling
        Chart.defaults.global.defaultFontFamily = '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
        Chart.defaults.global.defaultFontColor = '#292b2c';

        // Bar Chart Example
        var ctx = document.getElementById("myBarChart");
        var myLineChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($nba) ?>,
                datasets: [{
                    label: "Revenue",
                    backgroundColor: "rgba(2,117,216,1)",
                    borderColor: "rgba(2,117,216,1)",
                    data: <?= json_encode($total) ?>,
                }],
            },
            options: {
                scales: {
                    xAxes: [{
                        time: {
                            unit: 'month'
                        },
                        gridLines: {
                            display: false
                        },
                        ticks: {
                            maxTicksLimit: 6
                        }
                    }],
                    yAxes: [{
                        ticks: {
                            min: 0,
                            max: 40000000,
                            maxTicksLimit: 5
                        },
                        gridLines: {
                            display: true
                        }
                    }],
                },
                legend: {
                    display: false
                }
            }
        });
    </script>

    <script>
        // Set new default font family and font color to mimic Bootstrap's default styling
        Chart.defaults.global.defaultFontFamily = '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
        Chart.defaults.global.defaultFontColor = '#292b2c';

        // Area Chart Example
        var ctx = document.getElementById("myAreaChart");
        var myLineChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($angkatan) ?>,
                datasets: [{
                    label: "Sessions",
                    lineTension: 0.3,
                    backgroundColor: "rgba(2,117,216,0.2)",
                    borderColor: "rgba(2,117,216,1)",
                    pointRadius: 5,
                    pointBackgroundColor: "rgba(2,117,216,1)",
                    pointBorderColor: "rgba(255,255,255,0.8)",
                    pointHoverRadius: 5,
                    pointHoverBackgroundColor: "rgba(2,117,216,1)",
                    pointHitRadius: 50,
                    pointBorderWidth: 2,
                    data: <?= json_encode($jumlah) ?>,
                }],
            },
            options: {
                scales: {
                    xAxes: [{
                        time: {
                            unit: 'date'
                        },
                        gridLines: {
                            display: false
                        },
                        ticks: {
                            maxTicksLimit: 7
                        }
                    }],
                    yAxes: [{
                        ticks: {
                            min: 0,
                            max: 100,
                            maxTicksLimit: 5
                        },
                        gridLines: {
                            color: "rgba(0, 0, 0, .125)",
                        }
                    }],
                },
                legend: {
                    display: false
                }
            }
        });
    </script>




    <?php

    require_once "template/footer.php";

    ?>