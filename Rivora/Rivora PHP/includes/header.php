<!DOCTYPE html>
<html lang="en">

<head>
    <title><?php echo $page_title ?? $site_name; ?></title>
    <link rel="icon" href="images/icon.webp" type="image/gif" sizes="16x16">
    
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $meta_description ?? $site_name; ?>">
    <meta name="keywords" content="<?php echo $meta_keywords ?? ''; ?>">
    <meta name="author" content="<?php echo $meta_author ?? ''; ?>">

    <!-- CSS Files ================================================== -->
    <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css" id="bootstrap">
    <link href="css/plugins.css" rel="stylesheet" type="text/css" >
    <link href="css/swiper.css" rel="stylesheet" type="text/css" >
    <link href="css/swiper-custom-1.css" rel="stylesheet" type="text/css" >
    <link href="css/daterangepicker.css" rel="stylesheet" type="text/css" >
    <link href="css/style.css" rel="stylesheet" type="text/css" >
    <link href="css/coloring.css" rel="stylesheet" type="text/css" >
    <!-- color scheme -->
    <link id="colors" href="css/colors/scheme-01.css" rel="stylesheet" type="text/css" >
</head>

<body>
    
    <!-- header begin -->
    <header <?php echo isset($header_class) ? 'class="'.$header_class.'"' : ''; ?>>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="de-flex">
                        <div class="de-flex-col">
                            <!-- logo begin -->
                            <div id="logo">
                                <a href="index.php">
                                    <img class="logo-main" src="images/logo-black.webp" alt="" >
                                    <img class="logo-mobile" src="images/logo-black.webp" alt="" >
                                </a>
                            </div>
                            <!-- logo close -->
                        </div>

                        <div class="de-flex-col">
                            <div class="de-flex-col header-col-mid">
                                <!-- NAVIGATION MENU (edit menu.php) -->
                                <div class="de-flex-col header-col-mid">
                                    <?php include 'menu.php'; ?>
                                </div>
                                <!-- END NAVIGATION MENU -->
                            </div>
                        </div>

                        <div class="de-flex-col">
                            <div class="menu_side_area">
                                <a href="reservation.php" class="btn-main fx-slide hover-white"><span>Reservation</span></a>
                                <span id="menu-btn"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- header end -->

    <!-- content begin -->
    <main>

        <a href="#" id="back-to-top"></a>
        <!-- page preloader begin -->
        <div id="de-loader"></div>
            <!-- page preloader close -->