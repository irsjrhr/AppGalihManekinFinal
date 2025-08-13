<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3D Hair Style Studio - Virtual Barber Experience</title>
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>asset/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>asset/css/landing.css"> 
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>asset/css/katalog_tentang.css"> 

</head>
<body>
    <!-- Header -->
    <header>
        <nav class="container">
            <a href="<?= base_url() ?>#" class="logo" style="display: flex; align-items: center;">
                <img src="<?= base_url() ?>asset/gam/logo.png" alt="Cah Bagus" style="height: 70px;px; width:auto; margin-right:10px; object-fit:contain; display:block;">
            </a>
            <ul class="nav-links mt-2">
                <?php foreach ($data_nav as $row_nav) {?>
                    <li><a href="<?= $row_nav['link'] ?>"><?= $row_nav['menu'] ?></a></li>
                <?php } ?>
            </ul>
            <a href="<?= base_url('Manekin') ?>" class="cta-button">Mulai Sekarang</a>
        </nav>
    </header>