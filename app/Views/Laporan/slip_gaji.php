<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Slip Gaji - <?= $nama_pemanen ?></title>
    <!-- Tambahkan Bootstrap agar tombolnya cantik -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; color: #333; background-color: #f4f6f9; padding-top: 20px; padding-bottom: 50px; }
        .container { width: 600px; margin: 0 auto; background: #fff; border: 1px solid #ccc; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2 { margin: 0; color: #0f9d58; font-weight: bold; }
        .info { margin-bottom: 20px; }
        .info table { width: 100%; }
        table.rincian { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.rincian th, table.rincian td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        table.rincian th { background-color: #f8f9fa; }
        .total { text-align: right; font-weight: bold; font-size: 16px; background: #e8f5e9; padding: 10px; border-radius: 5px; color: #0f9d58; }
        .ttd { margin-top: 40px; display: flex; justify-content: space-between; text-align: center; }
        
        /* CSS Khusus Print: Tombol disembunyikan saat dicetak */
        @media print {
            body { background-color: #fff; padding: 0; }
            .container { border: none; box-shadow: none; width: 100%; padding: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>🌴 SAWIT PANEN POKTAN</h2>
        <p>Sistem Informasi Manajemen Panen Sawit</p>
    </div>

    <div class="info">
        <h3 style="text-align: center; text-decoration: underline;">SLIP GAJI PEMANEN</h3>
        <table>
            <tr>
                <td width="150"><strong>Nama Pemanen</strong></td>
                <td>: <?= $nama_pemanen ?></td>
            </tr>
            <tr>
                <td><strong>Kode Pemanen</strong></td>
                <td>: <?= $kode_pemanen ?></td>
            </tr>
            <tr>
                <td><strong>Periode</strong></td>
                <td>: <?= $periode ?></td>
            </tr>
        </table>
    </div>

    <table class="rincian">
        <thead>
            <tr>
                <th>Komponen Upah</th>
                <th style="text-align: right;">Jumlah</th>
                <th style="text-align: right;">Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Janjang (<?= number_format($tarif_janjang,0,',','.') ?>/Janjang)</td>
                <td style="text-align: right;"><?= number_format($total_janjang) ?></td>
                <td style="text-align: right;"><?= number_format($upah_janjang, 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td>Brondolan (<?= number_format($tarif_brondolan,0,',','.') ?>/Kg)</td>
                <td style="text-align: right;"><?= number_format($total_brondolan, 2) ?></td>
                <td style="text-align: right;"><?= number_format($upah_brondolan, 0, ',', '.') ?></td>
            </tr>
        </tbody>
    </table>

    <div class="total">
        TOTAL DITERIMA: Rp <?= number_format($total_upah, 0, ',', '.') ?>
    </div>

    <div class="ttd">
        <div>
            <p>Tanda Tangan Pemanen,</p>
            <br><br><br>
            <p>( __________________ )</p>
        </div>
        <div>
            <p>Hormat Kami (Admin),</p>
            <br><br><br>
            <p>( __________________ )</p>
        </div>
    </div>
</div>

<!-- 🔥 TOMBOL PRINT & KEMBALI (Akan hilang saat di-print) -->
<div class="container mt-3 no-print text-center">
    <button onclick="window.print()" class="btn btn-primary px-4 me-2">
        <i class="bi bi-printer"></i> Print / Simpan PDF
    </button>
    <a href="<?= base_url('laporan/gaji') ?>" class="btn btn-secondary px-4">
        <i class="bi bi-arrow-left"></i> Kembali ke Laporan
    </a>
</div>

</body>
</html>