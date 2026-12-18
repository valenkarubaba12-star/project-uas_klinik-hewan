<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran - <?= esc($pemeriksaan['kode_pemeriksaan']) ?></title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 300px;
            margin: auto;
            font-size: 12px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .line {
            border-bottom: 1px dashed #000;
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 10px;">
        <button onclick="window.print()">Cetak</button>
        <a href="<?= base_url('pembayaran') ?>">Kembali</a>
    </div>

    <div class="text-center">
        <h3 style="margin: 0;">SAHABAT SATWA</h3>
        <p style="margin: 2px 0;">Klinik Hewan</p>
        <p style="margin: 2px 0;">Jl. Satwa Sehat No. 1, City</p>
        <p style="margin: 2px 0;">Telp: 0812-3456-7890</p>
    </div>

    <div class="line"></div>
    <p>Kode: <?= esc($pemeriksaan['kode_pemeriksaan']) ?><br>
        Tanggal: <?= esc(date('d-m-Y H:i', strtotime($pembayaran['created_at']))) ?><br>
        Klien: <?= esc($pemeriksaan['nama_klien']) ?><br>
        Pasien: <?= esc($pemeriksaan['nama_hewan']) ?> (<?= esc($pemeriksaan['jenis']) ?>)<br>
        Dokter: <?= esc($pemeriksaan['nama_dokter']) ?><br>
        Kasir: <?= esc($kasir) ?></p>
    <div class="line"></div>

    <table>
        <?php foreach ($details as $item): ?>
            <tr>
                <td colspan="3"><?= esc($item['nama_obat']) ?></td>
            </tr>
            <tr>
                <td><?= (int) $item['jumlah'] ?> x <?= rupiah($item['harga_satuan'], false) ?></td>
                <td></td>
                <td class="text-right"><?= rupiah($item['subtotal'], false) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if ((float) $pemeriksaan['biaya_jasa'] > 0): ?>
            <tr>
                <td colspan="2">Jasa Dokter</td>
                <td class="text-right"><?= rupiah($pemeriksaan['biaya_jasa'], false) ?></td>
            </tr>
        <?php endif; ?>
    </table>

    <div class="line"></div>
    <table>
        <tr>
            <td>Total Tagihan</td>
            <td class="text-right"><?= rupiah($pembayaran['total_tagihan']) ?></td>
        </tr>
        <tr>
            <td>Bayar (<?= esc(strtoupper($pembayaran['metode'])) ?>)</td>
            <td class="text-right"><?= rupiah($pembayaran['jumlah_bayar']) ?></td>
        </tr>
        <tr>
            <td>Kembali</td>
            <td class="text-right"><?= rupiah($pembayaran['kembalian']) ?></td>
        </tr>
    </table>
    <div class="line"></div>

    <p class="text-center">-- Terima Kasih --<br>Semoga Peliharaan Anda Lekas Sehat</p>
</body>

</html>
