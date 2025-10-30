<?php
  $mahasiswa = [
            ["Jaka", "22001", "Informatika"],
            ["Sinta", "22002", "Sistem Informasi"],
            ["Budi", "22003", "Teknik Komputer"]
  ];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h2>Data Mahasiswa</h2>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Jurusan</th>
    </tr>

<?php
$no = 1;
foreach($mahasiswa as $mhs) : ?>  
   <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $mhs[0]; ?></td>
        <td><?php echo $mhs[1]; ?></td>
        <td><?php echo $mhs[2]; ?></td>
    </tr>
<?php endforeach; ?>

</table>
    
</body>
</html>