<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama Lengkap</th>
                <th>Jenis Kelamin</th>
                <th>Tanggal Lahir</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($mahasiswa as $item): ?>
            <tr>
                <td><?= $item['nim']; ?></td>
                <td><?= $item['nama']; ?></td>
                <td><?= $item['jk']; ?></td>
                <td><?= $item['tanggal_lahir']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        </table>
    </body>
</html>