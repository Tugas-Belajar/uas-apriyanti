<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>NO.</th>
            <th>NIM</th>
            <th>NAMA MAHASISWA</th>
            <th>ALAMAT</th>
            <th>NO.TELP</th>
        </tr>
        <?php
        $i = 1;
        foreach ($datamhs as $mhs) {
            echo "<tr>";
            echo "<td>" . $i++ . ".</td>";
            echo "<td>" . e($mhs['nim']) . "</td>";
            echo "<td>" . e($mhs['nama']) . "</td>";
            echo "<td>" . e($mhs['alamat']) . "</td>";
            echo "<td>" . e($mhs['telp']) . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
    Admin, <?= htmlspecialchars($nama_user) ?>
</body>
</html>
