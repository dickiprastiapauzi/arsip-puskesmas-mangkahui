<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Laporan' ?></title>
    <style>
        html, body {
            margin: 0;
            padding: 0;
            background: #fff;
            font-family: Arial, sans-serif;
        }

        @page {
            size: A4 portrait;
            margin: 15mm;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            border: 1px solid #000;
            padding: 6px;
            font-size: 12px;
        }

        table th {
            background: #f2f2f2;
            -webkit-print-color-adjust: exact;
        }
    </style>
</head>
<body>

<?= $this->renderSection('content') ?>

<script>
    window.onload = () => window.print();
</script>

</body>
</html>
