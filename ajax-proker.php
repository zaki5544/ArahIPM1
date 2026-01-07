<?php

require_once "../config.php";

$bidang = $_GET['bidang'];

$no = 1;
$queryProker = mysqli_query($koneksi, "SELECT * FROM tbl_bidang WHERE bidang = '$bidang'");
while ($data = mysqli_fetch_array($queryProker)) { ?>

    <tr>
        <td align="center"><?= $no++ ?></td> 
        <td><input type="text" name="proker[]" value="<?= $data['proker']?>" class="border-0 bg-transparent col-12" readonly></td>
        <td><input type="text" name="bidg[]" value="<?= $data['bidang']?>" class="border-0 bg-transparent col-12" readonly></td>
        <td><input type="number" name="rapbs[]" value="0" min="0" max="1000000000" step="10" class="form-control rapbs text-center" onchange="fnhitung()"></td>
    </tr>

<?php
}

#max masukin dana 1 milyar wkkw


?>