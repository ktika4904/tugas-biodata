<?php
// =======================
// VARIABEL PHP
// =======================

$nama_lengkap = "Kartika Sulistyowati";
$nama_panggilan = "Tika";
$agama = "Islam";
$tempat_lahir = "Semarang";
$tanggal_lahir = 15;
$bulan_lahir = "Oktober";
$tahun_lahir = 2009;
$alamat = "Jl.KIntelan Baru";
$keinginan_10_tahun = "Menjadi Programmer Sukses";
$hobi = ["Membaca", "Bermail Bulu Tangkis", "Menonton Film"];
$skills = 85;
$gender = "Perempuan";
$riwayat_pendidikan = [
    ["SD", "SDN Bendungan", 2016, 2022],
    ["SMP", "SMP Muhammadiyah Semarang", 2022, 2025],
    ["SMK", "SMK Negeri 8 Semarang", 2025, 2028]
];
$kewarganegaraan = "Indonesia";
$no_wa = "0882003052970";
$email = "ktika4904@email.com";
$makanan_favorit = ["Bakso", "Nasi Goreng", "Mie Ayam"];
$minuman_favorit = ["Teh Manis", "Jus Jambu", "Susu Coklat"];
$motto = "Jangan pernah menyerah sebelum mencoba!";

// HITUNG UMUR
$tahun_sekarang = date("Y");
$umur = $tahun_sekarang - $tahun_lahir;
$tahun_10_lagi = $tahun_sekarang + 10;
$umur_10_lagi = $umur + 10;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Biodata <?php echo $nama_panggilan; ?></title>
    <link rel="stylesheet" href="Mbuh.css">
</head>
<body>

<div class="container">

<h1>BIODATA DIRI</h1>

<img src="foto.jpeg" class="foto" alt="Foto">

<p><b>Nama Lengkap:</b> <?php echo $nama_lengkap; ?></p>
<p><b>Nama Panggilan:</b> <?php echo $nama_panggilan; ?></p>
<p><b>Agama:</b> <?php echo $agama; ?></p>
<p><b>Tempat, Tanggal Lahir:</b>
<?php echo "$tempat_lahir, $tanggal_lahir $bulan_lahir $tahun_lahir"; ?>
</p>
<p><b>Umur:</b> <?php echo $umur; ?> tahun</p>
<p><b>Alamat:</b> <?php echo $alamat; ?></p>
<p><b>Gender:</b> <?php echo $gender; ?></p>
<p><b>Kewarganegaraan:</b> <?php echo $kewarganegaraan; ?></p>
<p><b>No WA:</b> <?php echo $no_wa; ?></p>
<p><b>Email:</b> <?php echo $email; ?></p>

<h3>Hobi</h3>
<ol>
<?php foreach($hobi as $h){ ?>
    <li><?php echo $h; ?></li>
<?php } ?>
</ol>

<h3>Skills</h3>
<input type="range" value="<?php echo $skills; ?>" readonly>
<p><?php echo $skills; ?>%</p>

<h3>Makanan Favorit</h3>
<ul>
<?php foreach($makanan_favorit as $m){ ?>
    <li><?php echo $m; ?></li>
<?php } ?>
</ul>

<h3>Minuman Favorit</h3>
<ol type="A">
<?php foreach($minuman_favorit as $minum){ ?>
    <li><?php echo $minum; ?></li>
<?php } ?>
</ol>

<h3>Riwayat Pendidikan</h3>
<table>
<tr>
    <th>Tingkat</th>
    <th>Nama Sekolah</th>
    <th>Tahun Mulai</th>
    <th>Tahun Lulus</th>
</tr>
<?php foreach($riwayat_pendidikan as $r){ ?>
<tr>
    <td><?php echo $r[0]; ?></td>
    <td><?php echo $r[1]; ?></td>
    <td><?php echo $r[2]; ?></td>
    <td><?php echo $r[3]; ?></td>
</tr>
<?php } ?>
</table>

<h3>Keinginan 10 Tahun Lagi</h3>
<p>
Hai namaku <?php echo $nama_panggilan; ?>,
saat ini tahun <?php echo $tahun_sekarang; ?>,
aku berumur <?php echo $umur; ?> tahun.
10 tahun lagi di tahun <?php echo $tahun_10_lagi; ?>,
di umur <?php echo $umur_10_lagi; ?> tahun
aku ingin menjadi <?php echo $keinginan_10_tahun; ?>.
</p>

<h3>Motto Hidup</h3>
<div class="motto"><?php echo $motto; ?></div>

<br><br>
<a href="jadwal.php" class="btn">➡️ Lihat Jadwal</a>

</div>

<script src="Mbuh.js"></script>
</body>
</html>