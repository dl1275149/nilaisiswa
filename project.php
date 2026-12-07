
<?php
// Memulai session.
session_start();

// Membuat tempat penyimpanan siswa.
if (!isset($_SESSION['siswa'])) {
    $_SESSION['siswa'] = [];
}

// Memeriksa tombol simpan.
if (isset($_POST['simpan'])) {

    // Mengambil data dari formulir.
    $nama = htmlspecialchars(trim($_POST['nama']));
    $mtk = (float) $_POST['mtk'];
    $bahasa = (float) $_POST['bahasa'];
    $ipa = (float) $_POST['ipa'];

    // Memeriksa data yang dimasukkan.
    if (
        $nama !== "" &&
        $mtk >= 0 && $mtk <= 100 &&
        $bahasa >= 0 && $bahasa <= 100 &&
        $ipa >= 0 && $ipa <= 100
    ) {

        // Menyimpan data siswa.
        $_SESSION['siswa'][] = [
            'nama' => $nama,
            'mtk' => $mtk,
            'bahasa' => $bahasa,
            'ipa' => $ipa,
            'total' => $mtk + $bahasa + $ipa,
            'rata' => ($mtk + $bahasa + $ipa) / 3
        ];
    }

    // Kembali ke halaman utama.
    header("Location: project.php");
    exit;
}

// Memeriksa tombol hapus.
if (isset($_GET['hapus'])) {

    // Mengambil nomor data.
    $id = (int) $_GET['hapus'];

    // Menghapus data siswa.
    if (isset($_SESSION['siswa'][$id])) {
        unset($_SESSION['siswa'][$id]);
        $_SESSION['siswa'] = array_values($_SESSION['siswa']);
    }

    // Kembali ke halaman utama.
    header("Location: project.php");
    exit;
}

// Mengambil data siswa.
$siswa = $_SESSION['siswa'];
$totalSiswa = count($siswa);

// Menyiapkan variabel perhitungan.
$totalNilai = 0;
$tertinggi = 0;
$terendah = 100;
$lulus = 0;

// Menghitung nilai siswa.
foreach ($siswa as $data) {

    // Menjumlahkan rata-rata siswa.
    $totalNilai += $data['rata'];

    // Mencari nilai tertinggi dan terendah.
    $tertinggi = max($tertinggi, $data['rata']);
    $terendah = min($terendah, $data['rata']);

    // Menghitung jumlah siswa lulus.
    if ($data['rata'] >= 70) {
        $lulus++;
    }
}

// Menghitung rata-rata kelas.
$rataKelas = $totalSiswa > 0
    ? $totalNilai / $totalSiswa
    : 0;

// Mengatur nilai terendah jika belum ada siswa.
if ($totalSiswa == 0) {
    $terendah = 0;
}

// Mengambil data untuk halaman detail.
$detail = null;

if (isset($_GET['detail'])) {
    $id = (int) $_GET['detail'];
    $detail = $siswa[$id] ?? null;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Aplikasi Pengelolaan Nilai Siswa</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    margin: 0;
    padding: 25px;
    color: #1e293b;
}

.container {
    max-width: 1100px;
    margin: auto;
}

h1 {
    text-align: center;
    color: #1d4ed8;
}

.subtitle {
    text-align: center;
    color: #64748b;
    margin-bottom: 30px;
}

.card {
    background: white;
    padding: 22px;
    border-radius: 12px;
    margin-bottom: 20px;
    box-shadow: 0 3px 12px #00000010;
}

.card h2 {
    margin-top: 0;
    color: #1e40af;
}

.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    margin-bottom: 7px;
    font-weight: bold;
}

input {
    width: 100%;
    padding: 11px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
}

button {
    border: none;
    padding: 11px 18px;
    border-radius: 7px;
    cursor: pointer;
    background: #2563eb;
    color: white;
}

button:hover {
    background: #1d4ed8;
}

.summary {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.summary .card {
    margin: 0;
}

.summary h3 {
    color: #64748b;
    font-size: 14px;
}

.summary p {
    font-size: 25px;
    font-weight: bold;
    color: #2563eb;
    margin-bottom: 0;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #e2e8f0;
}

th {
    background: #2563eb;
    color: white;
}

tr:hover {
    background: #f8fafc;
}

.lulus {
    color: green;
    font-weight: bold;
}

.tidak {
    color: red;
    font-weight: bold;
}

.detail {
    background: #0d9488;
    text-decoration: none;
    color: white;
    padding: 7px 10px;
    border-radius: 5px;
}

.hapus {
    background: #dc2626;
    text-decoration: none;
    color: white;
    padding: 7px 10px;
    border-radius: 5px;
}

@media(max-width: 600px) {
    body {
        padding: 12px;
    }
}
</style>
</head>

<body>

<div class="container">

<h1>Pengelolaan Nilai Siswa</h1>
<p class="subtitle">Aplikasi Pengolahan Data Nilai Siswa</p>

<!-- FORM INPUT -->
<div class="card">
<h2>Tambah Data Siswa</h2>

<form method="POST">

<div class="form-group">
<label>Nama Siswa</label>
<input type="text" name="nama"
placeholder="Masukkan nama siswa" required>
</div>

<div class="form-group">
<label>Nilai Matematika</label>
<input type="number" name="mtk"
min="0" max="100" required>
</div>

<div class="form-group">
<label>Nilai Bahasa</label>
<input type="number" name="bahasa"
min="0" max="100" required>
</div>

<div class="form-group">
<label>Nilai IPA</label>
<input type="number" name="ipa"
min="0" max="100" required>
</div>

<button type="submit" name="simpan">
Simpan Data
</button>

</form>
</div>

<!-- RINGKASAN -->
<div class="summary">

<div class="card">
<h3>Total Siswa</h3>
<p><?= $totalSiswa ?></p>
</div>

<div class="card">
<h3>Rata-rata Kelas</h3>
<p><?= number_format($rataKelas, 2) ?></p>
</div>

<div class="card">
<h3>Nilai Tertinggi</h3>
<p><?= number_format($tertinggi, 2) ?></p>
</div>

<div class="card">
<h3>Nilai Terendah</h3>
<p><?= number_format($terendah, 2) ?></p>
</div>

<div class="card">
<h3>Jumlah Lulus</h3>
<p><?= $lulus ?></p>
</div>

</div>

<!-- TABEL DATA -->
<div class="card">

<h2>Daftar Nilai Siswa</h2>

<div class="table-wrapper">
<table>

<thead>
<tr>
<th>No</th>
<th>Nama</th>
<th>Matematika</th>
<th>Bahasa</th>
<th>IPA</th>
<th>Total</th>
<th>Rata-rata</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php if ($totalSiswa > 0): ?>

<?php foreach ($siswa as $i => $data): ?>

<tr>
<td><?= $i + 1 ?></td>

<td><?= $data['nama'] ?></td>

<td><?= $data['mtk'] ?? 0 ?></td>

<td><?= $data['bahasa'] ?? $data['indo'] ?? 0 ?></td>

<td><?= $data['ipa'] ?></td>

<td><?= $data['total'] ?></td>

<td><?= number_format($data['rata'], 2) ?></td>

<td>
<?php if ($data['rata'] >= 70): ?>
<span class="lulus">Lulus</span>
<?php else: ?>
<span class="tidak">Tidak Lulus</span>
<?php endif; ?>
</td>

<td>
<a class="detail" href="?detail=<?= $i ?>">Detail</a>

<a class="hapus"
href="?hapus=<?= $i ?>"
onclick="return confirm('Hapus data siswa?')">
Hapus
</a>
</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>
<td colspan="9">Belum ada data siswa.</td>
</tr>

<?php endif; ?>

</tbody>
</table>
</div>
</div>

<!-- DETAIL SISWA -->
<?php if ($detail !== null): ?>

<div class="card">

<h2>Detail Nilai Siswa</h2>

<table>
<tr>
<th>Nama Siswa</th>
<th>Matematika</th>
<th>Bahasa</th>
<th>IPA</th>
<th>Total</th>
<th>Rata-rata</th>
<th>Status</th>
</tr>

<tr>
<td><?= $detail['nama'] ?></td>
<td><?= $detail['mtk'] ?? 0 ?></td>
<td><?= $detail['bahasa'] ?? $detail['indo'] ?? 0 ?></td>
<td><?= $detail['ipa'] ?></td>
<td><?= $detail['total'] ?></td>
<td><?= number_format($detail['rata'], 2) ?></td>

<td>
<?= $detail['rata'] >= 70 ? 'Lulus' : 'Tidak Lulus' ?>
</td>
</tr>
</table>

<br>
<a href="project.php">Kembali</a>

</div>

<?php endif; ?>

</div>

</body>
</html>
