<?php

session_start();

if (!isset($_SESSION["ssLogin"])) {
    header("location: ../auth/login.php");
    exit();
}

require_once "../config.php";


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota</title>
    <style>
        <style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
            word-wrap: break-word;
        }
        th {
            background-color:rgb(74, 207, 13);
        }
        hr {
            border: none;
            height: 3px;
            background-color: grey;
        }
        @media print {
            table {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div style="text-align: center">
        <h2 style="margin-bottom: -15px">Laporan Data Anggota</h2>
        <h2 style="margin-bottom: 30px">PR IPM SMA Muhammadiyah 1 Gresik</h2>
    </div>

    <table>
        <thead>
            <tr>
                <td colspan="5">
                    <hr>
                </td>
            </tr>
            <tr>
                <th style="width: 15%;">NBA</th>
                <th style="width: 30%;">Nama</th>
                <th style="width: 15%;">Kelas</th>
                <th style="width: 25%;">Bidang</th>
                <th style="width: 15%;">Angkatan</th>
            </tr>
            <tr>
                <td colspan="5">
                    <hr>
                </td>
            </tr>
        </thead>
        <tbody>
            <?php
            $dataAnggota = mysqli_query($koneksi, "SELECT * FROM tbl_anggota");
            while ($data = mysqli_fetch_array($dataAnggota)) { ?>
                <tr>
                    <td><?= $data['nba'] ?></td>
                    <td><?= $data['nama'] ?></td>
                    <td><?= $data['kelas'] ?></td>
                    <td><?= $data['bidang'] ?></td>
                    <td><?= $data['angkatan'] ?></td>
                </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5">
                    <hr>
                    <p style="margin-bottom: -10px;">Gresik, <?= date('j F Y') ?></p>
                    <p style="margin-bottom: 100px;">Tertanda, <b>Ketua Umum PR IPM SMAMSATU</b></p>
                    <p style="margin-bottom: -15px;">Syifa Nur Faizzaturrahma</p>
                    <p>NBA.132580197</p>
                </td>
            </tr>
        </tfoot>
    </table>

    <script type="text/javascript">
        window.print();
    </script>

</body>
</html>