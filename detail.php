
<?php
// Mengambil data siswa dari session
session_start();
$data = $_SESSION['nilai'] ?? [];

$id = (int)($_GET['id'] ?? -1);

if (!isset($data[$id])) {
    header("Location: index.php");
    exit;
}

$d = $data[$id];
?>

<!DOCTYPE html>
<html>
<head>
<title>Detail Nilai Siswa</title>
<style>
body { font-family:Arial; margin:30px 6%; }
table { border-collapse:collapse; font-size:13px; }
th,td { padding:9px; border:1px solid #eee; text-align:left; }
th { background:#eee; }
.lulus { color:green; }
.gagal { color:red; }
</style>
</head>
<body>

<!-- Judul halaman detail -->
<h3>Detail Nilai Siswa</h3>

<!-- Menampilkan nilai siswa yang dipilih -->
<table>
<tr>
    <th>Nama</th>
    <th>Matematika</th>
    <th>Bahasa</th>
    <th>IPA</th>
    <th>Rata-rata</th>
    <th>Keterangan</th>
</tr>
<tr>
    <td><?= $d[0] ?></td>
    <td><?= $d[1] ?></td>
    <td><?= $d[2] ?></td>
    <td><?= $d[3] ?></td>
    <td><?= number_format($d[4],2) ?></td>
    <td class="<?= $d[5]=='Lulus'?'lulus':'gagal' ?>"><?= $d[5] ?></td>
</tr>
</table>

<br>
<a href="index.php">Kembali</a>

</body>
</html>
