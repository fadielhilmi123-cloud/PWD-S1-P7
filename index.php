<?php
require_once 'DataHewan.php';

$kucing = new Kucing();
$kucing->setNama("CrossHair");
$kucing->setUmur(2);
$anjing = new Anjing();
$anjing->setNama("Wrecker");
$anjing->setUmur(3);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Data Hewan</h2>

    <h3>Hewan 1</h3>
    Nama: <?= $kucing->getNama(); ?><br>
    Umur: <?= $kucing->getUmur(); ?> Tahun<br>
    Jenis: Kucing<br>
    Suara: <?= $kucing->getSuara(); ?>

    <hr>

    <h3>Hewan 2</h3>
    Nama: <?= $anjing->getNama(); ?><br>
    Umur: <?= $anjing->getUmur(); ?> Tahun<br>
    Jenis: Anjing<br>
    Suara: <?= $anjing->getSuara(); ?>
</body>
</html>