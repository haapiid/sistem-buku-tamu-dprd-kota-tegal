<!DOCTYPE html>
<html lang="en">
<head>
    <title>Daftar tamu</title>
</head>
<body>
    <h2>Daftar tamu</h2>
    <a href="<?= base_url('tamu/tambah') ?>">Tambah tamu</a>
    <table border="1">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Instansi</th>
            <th>Tgl Kunjungan</th>
        </tr>
        <?php $no = 1; foreach ($tamu as $p): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $p['nama'] ?></td>
            <td><?= $p['email'] ?></td>
            <td><?= $p['instansi'] ?></td>
            <td><?= $p['tgl_kunjungan'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
