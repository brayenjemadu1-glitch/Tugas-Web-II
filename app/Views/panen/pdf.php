<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Panen</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Data Tiket Panen Sawit</h2>
    <p>Tanggal Cetak: <?= date('d/m/Y') ?></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>No Doket</th>
                <th>Tanggal</th>
                <th>Blok</th>
                <th>Pemanen</th>
                <th>Krani</th>
                <th>Janjang</th>
                <th>Brondolan (Kg)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($panen as $p): ?>
                <tr>
                    <td><?= $p['ID_Tiket'] ?></td>
                    <td><?= $p['No_Doket'] ?></td>
                    <td><?= date('d/m/Y', strtotime($p['Tanggal'])) ?></td>
                    <td><?= $p['Kode_Blok'] ?></td>
                    <td><?= $p['Nama_Pemanen'] ?></td>
                    <td><?= $p['Nama_Krani'] ?></td>
                    <td><?= $p['Janjang'] ?></td>
                    <td><?= $p['Brondolan_KG'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>