<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require_once 'Mahasiswa.php';
require_once 'MataKuliah.php';
require_once 'Nilai.php';

// DATA MANUAL
$mhs = new Mahasiswa("Salsabila Edna R", "i43250326");

$mk1 = new MataKuliah("Pendidikan Agama Islam", 2);
$mk2 = new MataKuliah("Pendidikan Pancasila", 3);

$nilai = new Nilai();
$nilai->tambah($mk1, 4);
$nilai->tambah($mk2, 4);
?>

<!DOCTYPE html>
<html>
<head>
    <title>SIAKAD MINI</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>SIAKAD MINI</h1>

<a href="logout.php">Logout</a>

<h2>Data Mahasiswa</h2>
<p>Nama: <?= $mhs->getNama(); ?></p>
<p>NIM: <?= $mhs->getNim(); ?></p>

<h2>Kartu Hasil Studi (KHS)</h2>

<table border="1">
<tr>
    <th>Mata Kuliah</th>
    <th>SKS</th>
    <th>Nilai</th>
</tr>

<?php foreach ($nilai->getData() as $d): ?>
<tr>
    <td><?= $d['matkul']->getNama(); ?></td>
    <td><?= $d['matkul']->getSks(); ?></td>
    <td><?= $d['nilai']; ?></td>
</tr>
<?php endforeach; ?>

</table>

<h3>IPK: <?= $nilai->hitungIPK(); ?></h3>

<p><?= $mhs->cetak(); ?></p>

<button onclick="window.print()">Cetak</button>

</body>
</html>