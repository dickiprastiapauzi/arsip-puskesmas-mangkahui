<!DOCTYPE html>
<html lang="en">
<head>
    <?php require_once __DIR__ . '/style.php'; ?>
</head>

<body class="with-welcome-text">
<div class="container-scroller">

    <?php require_once __DIR__ . '/navbar.php'; ?>

    <div class="container-fluid page-body-wrapper">
        <?php require_once __DIR__ . '/sidebar.php'; ?>

        <div class="main-panel">
            <div class="content-wrapper">

                <?php
                if (file_exists($content)) {
                    require $content;
                } else {
                    echo "<b>View tidak ditemukan:</b> $content";
                }
                ?>

            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted">
                © <?= date('Y') ?> Puskesmas – Sistem Arsip Surat
            </span>
        </div>
    </footer>

</div>

<?php require_once __DIR__ . '/js.php'; ?>
</body>
</html>
