
<?php
// Menyimpan data siswa menggunakan session
session_start();
if (!isset($_SESSION['nilai'])) $_SESSION['nilai'] = [];

// Proses menyimpan nilai
if (isset($_POST['simpan'])) {
    $nama = htmlspecialchars($_POST['nama']);
    $mtk = $_POST['mtk'];
    $indo = $_POST['indo'];
    $ipa = $_POST['ipa'];

    $rata = ($mtk + $indo + $ipa) / 3;
    $status = $rata >= 70 ? "Lulus" : "Tidak Lulus";

    $_SESSION['nilai'][] = [$nama, $mtk, $indo, $ipa, $rata, $status];

    header("Location: index.php");
    exit;
}

$data = $_SESSION['nilai'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Aplikasi Pengolahan Nilai</title>
<style>
body { font-family:Arial; margin:25px 5%; font-size:12px; }
.logo {
    width: 100px;
    height: auto;
    display: block;
    margin: auto;
}

header { text-align:center; border-bottom:4px double black; padding-bottom:5px; }
header h3, header h4, header p { margin:3px; }

form { width:230px; margin:15px auto 25px; }
input { width:100%; box-sizing:border-box; margin:4px 0 8px; padding:5px; }
label { display:block; }

button { background:#48a75c; color:white; border:0; padding:7px 12px; }

table { width:100%; border-collapse:collapse; font-size:11px; }
th, td { padding:5px; border:1px solid #eee; text-align:left; }
th { background:#eee; }

a { color:blue; }
.lulus { color:green; }
.gagal { color:red; }
</style>
</head>
<body>

<!-- Header sekolah -->
<header>
    <img src="logo.jpeg" class="logo">
    <b>Aplikasi Pengolahan Nilai Ujian</b>
    <h4>SMK Negeri 1 Tengaran</h4>
    <p>Jl. Darurnaim Desa Karangduren Kec. Tengaran Kab. Semarang</p>
</header>

<!-- Form input nilai -->
<form method="POST">
    <label>Nama Siswa</label>
    <input type="text" name="nama" required>

    <label>Nilai Matematika</label>
    <input type="number" name="mtk" min="0" max="100" required>

    <label>Nilai Bahasa</label>
    <input type="number" name="indo" min="0" max="100" required>

    <label>Nilai IPA</label>
    <input type="number" name="ipa" min="0" max="100" required>

    <button name="simpan">Submit Data</button>
</form>

<!-- Tabel daftar nilai siswa -->
<b>Daftar Nilai Siswa</b>
<br><br>

<table>
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Matematika</th>
    <th>Bahasa</th>
    <th>IPA</th>
    <th>Rata-rata</th>
    <th>Keterangan</th>
    <th>Detail</th>
</tr>

<?php foreach ($data as $i => $d) { ?>
<tr>
    <td><?= $i+1 ?></td>
    <td><?= $d[0] ?></td>
    <td><?= $d[1] ?></td>
    <td><?= $d[2] ?></td>
    <td><?= $d[3] ?></td>
    <td><?= number_format($d[4],2) ?></td>
    <td class="<?= $d[5]=='Lulus'?'lulus':'gagal' ?>"><?= $d[5] ?></td>
    <td><a href="detail.php?id=<?= $i ?>">Detail</a></td>
</tr>
<?php } ?>

<?php if (empty($data)) { ?>
<tr><td colspan="8">Belum ada data</td></tr>
<?php } ?>
</table>

</body>
</html>
