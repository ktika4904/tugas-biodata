<?php
$jadwal = [
    "Senin" => ["MTK","MTK","SJH","PAG","PAG","PAG","BNG","BNG","BIN","BIN","-","-","-"],
    "Selasa" => ["IPAS","IPAS","IPAS","IPAS","PPS","PPS","BJW","BJW","SNM","SNM","-","-","-"],
    "Rabu" => ["PGD","PGD","PGD","PGD","PGD","PGD","GIM","GIM","GIM","GIM","-","-","-"],
    "Kamis" => ["POR","POR","POR","SJR","BNG","BNG","MTK","MTK","BIN","BIN","-","-","-"],
    "Jumat" => ["INF","INF","KKA","KKA","IPAS","IPAS","PGD","PGD","-","-","-","-","-"]
];

$piket = [
    "Senin" => ["Cindy","Nata","Tsabita","Naila","Kartika","Rasya","Yusuf","Habibi"],
    "Selasa" => ["Keisha","Shafanira","Aurora","Sila","Syauqi","Nail","Wahyu"],
    "Rabu" => ["Anin","Shifa","Tania","Fasya","Eka","Dzaky","Vino"],
    "Kamis" => ["Aida","Maharani","Alya","Denia","Ravid","Ibnu","Tegar"],
    "Jumat" => ["Aqila","Alais","Gendhis","Cloudya","Aziz","Raka","Rahyan"]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Jadwal Pelajaran</title>
</head>
<body>

<h2 style="text-align">JADWAL PELAJARAN</h2>

<table style="border-collapse: collapse; border:1px solid black;">
    <tr>
        <th style="border:1px solid black;">Hari</th>
        <?php for($i=1;$i<=13;$i++){ ?>
            <th style="border:1px solid black;">Jam <?php echo $i; ?></th>
        <?php } ?>
    </tr>

    <?php foreach($jadwal as $hari => $mapel){ ?>
        <tr>
            <td style="border:1px solid black;"><?php echo $hari; ?></td>
            <?php foreach($mapel as $m){ ?>
                <td style="border:1px solid black;"><?php echo $m; ?></td>
            <?php } ?>
        </tr>
    <?php } ?>
</table>

<br><br>

<h2 align="center">JADWAL PIKET</h2>

<table style="border-collapse: collapse; border:1px solid black;">
    <tr>
        <th style="border:1px solid black;">Hari</th>
        <th style="border:1px solid black;">Nama Petugas</th>
    </tr>

    <?php foreach($piket as $hari => $nama){ ?>
        <tr>
            <td style="border:1px solid black;"><?php echo $hari; ?></td>
            <td style="border:1px solid black;"><?php echo implode(", ", $nama); ?></td>
        </tr>
    <?php } ?>
</table>

</body>
</html>