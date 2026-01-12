<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan</title>

    <style>
        html,
        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            font-family: Arial, Helvetica, sans-serif;
            color: #000;
        }

        @page {
            size: A4 portrait;
            margin: 15mm;
        }

        h2,
        h4 {
            margin: 0;
        }

        hr {
            margin: 10px 0 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
        }

        th {
            background: #f2f2f2;
            -webkit-print-color-adjust: exact;
        }
    </style>
</head>

<body>

    <div style="text-align:center;">
        <h2>PUSKESMAS MANGKAHUI</h2>
        <h4>LAPORAN SURAT MASUK & KELUAR</h4>
        <hr>
    </div>

    <p>
        <strong>Periode:</strong>
        <?= $laporan['periode_awal'] ?> s/d <?= $laporan['periode_akhir'] ?>
    </p>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Jenis Surat</th>
                <th>No Surat</th>
                <th>Asal / Tujuan</th>
                <th>Kategori</th>
                <th>Perihal</th>
                <th width="15%">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            foreach ($surat as $s): ?>
                <tr>
                    <td align="center"><?= $no++ ?></td>
                    <td><?= htmlspecialchars($s['jenis_surat'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($s['no_surat'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($s['pihak'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($s['nama_kategori'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($s['perihal'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td align="center">
                        <?= date('d-m-Y', strtotime($s['tanggal'])) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>

    </table>

    <div style="margin-top:60px; text-align:right;">
        <p>Mangkahui, <?= date('d-m-Y') ?></p>
        <p>Mengetahui,</p>
        <br><br>
        <strong>Kepala Puskesmas</strong>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>

</body>

</html>