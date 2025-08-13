    
<?php 
$data_menu_opt = [
    ["menu" => "Hapus", "link" => "#hapus", "icon" => "fas fa-eraser"],
    ["menu" => "Update", "link" => "#hapus", "icon" => "fas fa-pen"],
];
?>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- CSS Source -->
    <link rel="stylesheet" href="<?= base_url() ?>asset/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>asset/css/style.css">
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>asset/css/panel.css"> <!--- Untuk nav header  -->
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>asset/css/panel_add.css">
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>asset/css/panel_user.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
    <!-- End Of CSS Source -->


    <title> User Panel </title>
    <style type="text/css">
        .form_search{
            display: none!important;
        }
    </style>

</head>
<body>
    <div class="loader_page"></div>



    <header style="display: none;">
        <!-- Nav nav_header -->
        <nav class="nav_header">
            <div class="container-fluid">
                <div class="row">
                    <!-- Col Left' -->
                    <div class="col col_left">
                        <div class="responsive_content">
                            <div class="content">
                                <span class="btn_sidebar">
                                    <i class="fas fa-bars"></i>
                                </span>
                                <a href="">
                                    <img src="<?= base_url() ?>asset/gam/logo.png" class="logo_sidebar">
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- End Of Col Left' -->
                    <!-- Col Right' -->
                    <div class="col col_right">
                        <div class="box_profile" data-toggle="modal" data-target="#modal_menu">
                            <img src="<?= base_url() ?>asset/gam/banner_login.png" class="img_profile">
                            <div class="info_profile">
                                <div class="info_user text_flow_multi1">
                                    Irshandy Juniar Hardad
                                </div>
                                <div class="info_role">
                                    Admin
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Of Col Right' -->

                </div>
            </div>
        </nav>
        <!-- End Of Nav nav_header -->

    </header>


    <!-- Sidebar and Page is begin  -->
    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
            <div class="sidebar sidebar_mini">
                <div class="content_sidebar">
                    <button class="btn btn-default btn_close">
                        <i class="fas fa-times"></i>
                    </button>
                    <!-- container header -->

                    <div class="container-fluid container_header">
                        <div class="row row_header justify-content-center">
                            <img src="<?= base_url() ?>asset/gam/logosimple.png" class="logo">
                        </div>
                    </div>
                    <!-- End Of container header -->


                    <style type="text/css">
                    .row_menu_user{
                        padding: 0;
                    }
                    .col_menu{
                        max-width: 100%;
                        word-wrap: break-word;
                        text-align: center;
                        padding: 0;
                    }
                    .col_menu a{
                        text-align: center;
                        font-size: 13px !important;
                        display: block;
                    }
                    .col_menu a i{
                        margin-bottom: 5px;
                        font-size: 25px !important;
                    }
                </style>
                <div class="container-fluid container_menu_data">
                    <?php foreach ($data_sidebar_panel as $key_index => $row_sidebar_menu ){?>
                        <?php 
                        $nama_menu = $row_sidebar_menu['menu'];
                        $icon_menu = $row_sidebar_menu['icon'];
                        $link_menu = $row_sidebar_menu['url'];
                        ?>
                        <!-- Row Menu -->
                        <div class="row row_menu_user" style="padding: 0;">
                            <div class="col-12 col_menu">
                                <a href="<?= $link_menu ?>">
                                    <i class="<?= $icon_menu ?>"> </i>
                                    <br>
                                    <?= $nama_menu ?>
                                </a>
                            </div>
                        </div>
                        <!-- End Of Row Data Menu -->
                    <?php  } ?>
                </div>
                <!-- End Of Container menu data -->

            </div>
            <!-- End Of Content Sidebar -->


        </div>
        <!-- End Of Sidebar -->

        <!-- Content Prime -->
        <div class="col content_prime">            
            <!-- Lanjutannya di halaman terkait agar sifat flex terimplementasikan -->  
            <header>
                <!-- Nav nav_header -->
                <nav class="nav_header">
                    <div class="container-fluid">
                        <div class="row">
                            <!-- Col Left' -->
                            <div class="col col_left">
                                <div class="responsive_content">
                                    <div class="content">
                                        <span class="btn_sidebar">
                                            <i class="fas fa-bars"></i>
                                        </span>
                                        <a href="">
                                            <img src="<?= base_url() ?>asset/gam/logo.png" class="logo_sidebar">
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!-- End Of Col Left' -->
                            <!-- Col Right' -->
                            <div class="col col_right">
                                <div class="box_profile" data-toggle="modal" data-target="#modal_menu">
                                    <img src="<?= base_url() ?>asset/gam/banner_login.png" class="img_profile">
                                    <div class="info_profile">
                                        <div class="info_user text_flow_multi1">
                                            Irshandy Juniar Hardad
                                        </div>
                                        <div class="info_role">
                                            Admin
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End Of Col Right' -->

                        </div>
                    </div>
                </nav>
                <!-- End Of Nav nav_header -->

            </header>








