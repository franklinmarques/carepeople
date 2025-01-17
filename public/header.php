<?php
ob_start();
include("admin/inc/config.php");
include("admin/inc/functions.php");
include("admin/inc/CSRF_Protect.php");

/**
 * @var PDO $pdo
 */

$csrf = new CSRF_Protect();
$error_message = '';
$success_message = '';
$error_message1 = '';
$success_message1 = '';
$og_slug = '';

// Getting the basic data for the website from database
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetch(PDO::FETCH_ASSOC);

$logo = $result['logo'] ?? null;
$favicon = $result['favicon'] ?? null;
$contact_email = $result['contact_email'] ?? null;
$contact_phone = $result['contact_phone'] ?? null;
$color_front_end = $result['color_front_end'] ?? null;
$color_back_end = $result['color_back_end'] ?? null;
$top_bar_phone = $result['top_bar_phone'] ?? null;
$top_bar_email = $result['top_bar_email'] ?? null;


$statement = $pdo->prepare("SELECT b.*
                                      FROM tbl_menu a 
                                      JOIN tbl_menu b ON b.menu_parent = a.menu_id 
                                      WHERE a.page_id=?");
$statement->execute([1]);
$submenuAbout = $statement->fetchAll(PDO::FETCH_ASSOC);


$statement = $pdo->prepare("SELECT b.*
                                      FROM tbl_menu a 
                                      JOIN tbl_menu b ON b.menu_parent = a.menu_id 
                                      WHERE a.page_id=?");
$statement->execute([6]);
$submenuPrivacy = $statement->fetchAll(PDO::FETCH_ASSOC);


$statement = $pdo->prepare("SELECT b.*
                                      FROM tbl_menu a 
                                      JOIN tbl_menu b ON b.menu_parent = a.menu_id 
                                      WHERE a.page_id=?");
$statement->execute([8]);
$submenuDisclaimer = $statement->fetchAll(PDO::FETCH_ASSOC);


$statement = $pdo->prepare('SELECT state_id, state_name, state_code FROM tbl_states ORDER BY state_code ASC');
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$states = array_column($result, 'state_name', 'state_id');
$statesCode = array_column($result, 'state_code', 'state_id');


$statement = $pdo->prepare('SELECT a.city_id, a.city_name 
                                     FROM tbl_cities a
                                     INNER JOIN tbl_states b ON b.state_id = a.state_id
                                     LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                     WHERE b.state_id=?
                                     ORDER BY c.state_id DESC, a.city_name ASC');
$statement->execute([$_SESSION['user']['state_id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$cities = array_column($result, 'city_name', 'city_id');


$rowSegments = $pdo->query('SELECT * FROM tbl_segments ORDER BY segment_name ASC', PDO::FETCH_ASSOC)->fetchAll();
$segments = ['' => 'selecione...'] + array_column($rowSegments, 'segment_name', 'segment_id');

$rowDeficiencies = $pdo->query('SELECT * FROM tbl_deficiency ORDER BY FIELD(id, 0, id), name ASC', PDO::FETCH_ASSOC)->fetchAll();
$deficiencies = array_column($rowDeficiencies, 'name', 'id');

?>
<!DOCTYPE html>
<html class="no-js" lang="pt-br">

<head>
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8"/>

    <?php

    $og_photo = '';
    $og_title = '';
    $og_description = '';
    $meta_description = '';
    $meta_keyword = '';
    $meta_title = '';

    // Getting the current page URL
    $cur_page = substr($_SERVER["SCRIPT_NAME"], strrpos($_SERVER["SCRIPT_NAME"], "/") + 1);

    if ($cur_page == 'about.php') {
        $statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
        $statement->execute([1]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        $meta_description = $result['meta_description'] ?? '';
        $meta_keyword = $result['meta_keyword'] ?? '';
        $meta_title = $result['meta_title'] ?? '';
    }

    if ($cur_page == 'faq.php') {
        $statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
        $statement->execute([3]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        $meta_description = $result['meta_description'] ?? '';
        $meta_keyword = $result['meta_keyword'] ?? '';
        $meta_title = $result['meta_title'] ?? '';
    }

    if ($cur_page == 'testimonial.php') {
        $statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
        $statement->execute([5]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        $meta_description = $result['meta_description'] ?? '';
        $meta_keyword = $result['meta_keyword'] ?? '';
        $meta_title = $result['meta_title'] ?? '';
    }

    if ($cur_page == 'contact.php') {
        $statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
        $statement->execute([2]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        $meta_description = $result['meta_description'] ?? '';
        $meta_keyword = $result['meta_keyword'] ?? '';
        $meta_title = $result['meta_title'] ?? '';
    }

    if ($cur_page == 'news.php') {
        $statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
        $statement->execute([4]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        $meta_description = $result['meta_description'] ?? '';
        $meta_keyword = $result['meta_keyword'] ?? '';
        $meta_title = $result['meta_title'] ?? '';
    }

    if ($cur_page == 'news-single.php') {
        $statement = $pdo->prepare("SELECT * FROM tbl_news WHERE news_id=?");
        $statement->execute([$_REQUEST['id']]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        $og_photo = $result['photo'] ?? '';
        $og_title = $result['news_title'] ?? '';
        $og_description = substr(strip_tags($result['news_content'] ?? ''), 0, 200) . '...';
        $meta_description = $result['meta_description'] ?? '';
        $meta_keyword = $result['meta_keyword'] ?? '';
        $meta_title = $result['meta_title'] ?? '';
    }

    if ($cur_page == 'category.php') {
        $statement = $pdo->prepare("SELECT * FROM tbl_category WHERE category_id=?");
        $statement->execute([$_REQUEST['id']]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        $meta_description = $result['meta_description'] ?? '';
        $meta_keyword = $result['meta_keyword'] ?? '';
        $meta_title = $result['meta_title'] ?? '';
    }

    if ($cur_page == 'index.php') {
        $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
        $statement->execute();
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        $meta_description = $result['meta_description_home'] ?? '';
        $meta_keyword = $result['meta_keyword_home'] ?? '';
        $meta_title = $result['meta_title_home'] ?? '';
    }

    if ($cur_page == 'search-result.php') {
        $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=?");
        $statement->execute([1]);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        $meta_description = $result['meta_description_search_result_page'] ?? '';
        $meta_keyword = $result['meta_keyword_search_result_page'] ?? '';
        $meta_title = $result['meta_title_search_result_page'] ?? '';
    }


    $statement = $pdo->prepare("SELECT * FROM tbl_service ORDER BY name");
    $statement->execute();
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);

    $buscaTipos = array_column($result, 'name', 'name');

    ?>
    <meta name="description" content="<?= $meta_description ?>">
    <meta name="keywords" content="<?= $meta_keyword ?>">
    <title><?= $meta_title ?></title>

    <!-- Favicon -->
    <link href="<?= BASE_URL ?>assets/uploads/<?= $favicon ?>" rel="shortcut icon" type="image/png">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="<?= BASE_URL ?>css/jquery-ui.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/animate.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/lightbox.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/normalize.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/slicknav.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/responsive.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/chosen.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/datatables.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/jquery.zoom.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/tagsinput.css">

    <?php if ($cur_page == 'news.php'): ?>
        <meta property="og:title" content="<?= $og_title ?>">
        <meta property="og:type" content="website">
        <meta property="og:url" content="<?= BASE_URL . 'news.php?slug=' . $og_slug ?>">
        <meta property="og:description" content="<?= $og_description ?>">
        <meta property="og:image" content="<?= BASE_URL ?>assets/uploads/<?= $og_photo ?>">
    <?php endif; ?>

    <!--<script type="text/javascript"
            src="//platform-api.sharethis.com/js/sharethis.js#property=5993ef01e2587a001253a261&product=inline-share-buttons"></script>-->

    <style>

        <?php
            /*require_once "scssphp/scss.inc.php";

            use ScssPhp\ScssPhp\Compiler;

            $scss = new Compiler();

            $scss->setVariables([
                    'theme-colors' => [
                            'primary' => "#{$color_front_end}",
                            'secondary' => "#{$color_back_end}"
                ]
                ]);

            echo $scss->compile('@import "bootstrap.scss";');*/
        ?>

        .menu-area .container {
            /*height: 70px !important;*/
        }

        .form-control:focus,
        .custom-file-input:focus ~ .custom-file-label {
            border-color: <?= '#' . $color_front_end ?>;
            box-shadow: none;
        }

        .logo {
            padding: 5px 0;
        }

        .slicknav_brand {
            width: 172px;
            height: auto;
            padding: 1px 12px;
        }

        .slicknav_menu {
            background: #fff !important;
            font-size: 16px;
        }

        .slicknav_menu span.slicknav_menutxt {
            display: none !important;
        }

        .slicknav_nav .slicknav_txtnode {
            margin-left: 15px;
            border: 1px solid #ccc;
        }

        .slicknav_menu a {
            font-weight: bold;
            color: <?= '#' . $color_front_end ?>;
            padding: 2px 10px;
        }

        .slicknav_btn {
            background-color: transparent;
            margin: 0;
        }

        .slicknav_menu .slicknav_menutxt {
            display: block;
            line-height: 1.188em;
            float: left;
            color: <?= '#' . $color_front_end ?>;
            font-weight: 700;
            text-shadow: 0 1px 3px rgba(187, 187, 187, 0.37);
        }

        .slicknav_menu .slicknav_icon-bar {
            background-color: <?= '#' . $color_front_end ?>;
        }

        .modal-content {
            /*background-color: #ffffffd9*/
            /*background-color: #fffc*/
            background-color: rgba(255, 255, 255, 0.96);
            border-radius: .5rem;
        }

        .modal .btn-primary {
            -webkit-transition: all 0.4s ease;
            transition: all 0.4s ease;
            /*border-radius: 0;*/
            /*padding: 10px 20px;*/
            background-color: <?= '#' . $color_front_end ?>;
            border-color: <?= '#' . $color_front_end ?>
        }


        ul.main-menu li ul li {
            display: none;
            padding: 0;
            background: #fff !important;
            visibility: hidden;
        }

        ul.main-menu li:hover ul li a {
            background: #fff !important;
            color: <?= '#' . $color_front_end ?> !important;
        }

        ul.main-menu li ul li:hover a {
            background: #fff !important;
            color: <?= '#' . $color_front_end ?> !important;
        }

        ul.main-menu li ul li:hover a:hover {
            background: <?= '#' . $color_front_end ?> !important;
            color: #fff !important;
        }

        .top-header,
        ul.main-menu li:hover a,
        .searchbox input[type='submit'],
        .headline h2:after,
        .service-item .more a,
        .job1 .item:hover,
        .testimonial-gallery .owl-dots .owl-dot.active,
        .latest-pra a,
        .newsletter-area .overlay,
        .footer-social-link ul li a,
        .scroll:before,
        .faq-accordion dt.open,
        .contact-form .btn-primary,
        .search-result .item .left .apply a {
            background: <?= '#' . $color_front_end ?> !important;
        }

        .top-header .btn {
            /*border: 1px solid #ffffff80;*/
            /*border-radius: 0;*/
            font-weight: 700;
        }

        ul.main-menu li a,
        .job1 .item .icon i,
        .footer-item ul li a:hover,
        .copyright .right ul li a:hover,
        .faq-accordion dt a,
        .faq-area .faq-accordion dt a:after,
        .single-blog-text ul li,
        .single-blog-text ul li a,
        .categories ul li:before,
        .contact-text i,
        .contact-text h3,
        .search-result .item h2,
        .search-result .item .right .part a,
        div.headline {
            color: <?= '#' . $color_front_end ?> !important;
        }

        .job1 .item:hover,
        .testimonial-photo,
        .footer-social-link ul li a,
        .form-group input:focus,
        .form-group textarea:focus,
        .contact-form .btn-primary {
            border-color: <?= '#' . $color_front_end ?> !important;
        }

        ul.main-menu li:hover a,
        .job1 .item:hover .icon i,
        .faq-accordion dt.open a,
        .faq-area .faq-accordion dt.open a:after {
            color: #fff !important;
        }

        .searchbox input[type='submit']:hover,
        .latest-pra a:hover,
        .contact-form .btn-primary:hover,
        .search-result .item .left .apply a:hover {
            background: #000 !important;
        }

        .contact-form .btn-primary:hover {
            border-color: #000 !important;
        }

        .footer-social-link ul li a:hover {
            background-color: transparent !important;
        }

        #nav li a ul.main-submenu {
            display: none;
        }

        #nav li a:hover ul.main-submenu {
            display: block;
        }

        ul.main-menu li ul {
            position: absolute;
            width: auto;
            top: 54px;
            left: auto;
            z-index: 999;
            white-space: nowrap;
            border: 1px solid #dddddd;
        }

        .logo img {
            height: 40px !important;
        }

        @media only screen and (max-width: 767px) {
            .slider-area .container .btn-group .service-item .desc p {
                font-size: 11px;
            }

            /*#modal_register h4 {
                font-size: 100%;
            }*/
            .slicknav_brand {
                width: 122px;
                height: auto;
                padding: 1px 12px;
            }

            .logo img {
                height: 20px !important;
            }
        }

        @media only screen and (min-width: 768px) {
            .top-header a {
                font-size: 16px;
            }
        }

        #menu_user .dropdown-menu,
        #menu_user_mobile .dropdown-menu {
            min-width: 120px !important;
            display: none;
        }

        #menu_user:hover .dropdown-menu,
        #menu_user_mobile:hover .dropdown-menu {
            display: block;
        }

        #menu_user .dropdown-menu a,
        #menu_user_mobile .dropdown-menu a {
            font-weight: bold !important;
            padding: 0 10px !important;
            color: #000 !important;
        }

        #menu_user .dropdown-menu a:hover,
        #menu_user_mobile .dropdown-menu a:hover {
            background-color: <?= '#' . $color_front_end ?> !important;
            color: #fff !important;
        }

        #modal_register .card {
            border-radius: 8px;
        }

        .btn_home {
            font-size: 1rem;
            padding: 0 1px;
            border-radius: 50%;
            width: 26px;
            text-align: center;
        }

        .btn_home i {
            margin-right: 0 !important;
        }

        .btn_home i:hover {
            color: <?= '#' . $color_front_end ?> !important;
        }

        ul.main-menu li {
            position: relative;
            display: inline-block;
            padding: 2px 0 !important;
        }
    </style>

</head>

<body>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$user = $statement->fetch(PDO::FETCH_ASSOC);
if (empty($user)) {
    $statement = $pdo->prepare('DESCRIBE tbl_user');
    $statement->execute();
    $user = $statement->fetchAll(PDO::FETCH_COLUMN);
    $user = array_combine($user, array_pad([], count($user), null));
}

// Getting Facebook comment code from the database
$statement = $pdo->prepare("SELECT * FROM tbl_comment WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    echo $row['code_body'];
}
?>

<!--Preloader Start-->
<!--<div id="preloader">
    <div id="status" style="background-image: url(<?php /*echo BASE_URL; */ ?>img/preloader/preloader.gif)"></div>
</div>-->
<!--Preloader End-->

<!--Top-Header Start-->
<div class="top-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md d-none d-md-block">
                <div class="top-header-left">
                    <div class="btn btn-link logo" style="box-shadow: none;">
                        <a href="<?= BASE_URL ?>"><img
                                    src="<?= BASE_URL ?>assets/uploads/<?= $logo ?>" alt=""></a>
                    </div>
                    <span class="text-light">|</span>
                    <a class="btn btn-outline-light btn-sm rounded-circle text-center btn_home"
                       href="<?= BASE_URL ?>"><i class="fa fa-home text-light"></i></a>
                    <a class="btn btn-outline-light btn-sm rounded-circle text-center btn_home"
                       href="<?= BASE_URL ?>contact"><i class="fa fa-envelope text-light"></i></a>
                    <!--<a class="btn btn-outline-light btn-sm mx-1 rounded-circle text-center btn_home"
                       href="<?php /*echo BASE_URL; */ ?>como-funciona.php"><i
                                class="fa fa-question text-light"></i></a>-->
                    <?php if (isset($_SESSION['user'])): ?>
                        <?php if ($_SESSION['user']['role'] == 'Admin'): ?>
                            <a href="admin" target="_blank" style="color:#fff;"><u>Área do administrador</u></a>&emsp;
                        <?php elseif ($_SESSION['user']['role'] == 'Company'): ?>
                            <!--                            <a href="area-da-empresa.php" style="color:#fff;"><u>Área da empresa</u></a>&emsp;-->
                        <?php elseif ($_SESSION['user']['role'] == 'Purchaser' or $_SESSION['user']['role'] == 'Customer'): ?>
                            <a href="disclaimer" style="color:#fff;"><u>Área do comprador</u></a>&emsp;
                        <?php elseif ($_SESSION['user']['role'] == 'Professional'): ?>
                            <!--                            <a href="about.php" style="color:#fff;"><u>Área do profissional</u></a>&emsp;-->
                            <!--                            <a href="curriculum-vitae.php" style="color:#fff;"><u>Encontrar Plantões</u></a>-->
                        <?php endif; ?>
                        <a href="privacy-policy?tab=1" class="mx-1" style="color:#fff;"><u>Plantões</u></a>&emsp;
                        <a href="central-vagas?tab=1" style="color:#fff;"><u>Vagas</u></a>&emsp;
                        <a href="cursos" class="mx-1" style="color:#fff;"><u>Cursos</u></a>
                        <!--<a href="javascript:void(0)" data-toggle="modal" data-target="#modal_search_vacancies"
                           style="color:#fff;"><u>Vagas</u></a>-->
                    <?php else: ?>
                        <a href="javascript:void(0)" class="mx-1" data-toggle="modal" data-target="#modal_unauthorized"
                           style="color:#fff;" data-redirect="privacy-policy?tab=1"><u>Plantões</u></a>&emsp;
                        <a href="javascript:void(0)" data-toggle="modal" data-target="#modal_unauthorized"
                           style="color:#fff;" data-redirect="central-vagas?tab=1"><u>Vagas</u></a>&emsp;
                        <a href="javascript:void(0)" class="mx-1" data-toggle="modal" data-target="#modal_unauthorized"
                           style="color:#fff;" data-redirect="cursos"><u>Cursos</u></a>
                    <?php endif; ?>
                    <!--<a href="javascript:void(0)" data-toggle="modal" data-target="#modal_unauthorized"
                       style="color:#fff;"><u>Encontrar Plantões</u></a>-->
                </div>
            </div>
            <!--<div class="col-md-4 d-none d-md-block text-center">
                <div class="top-header-left">
                    <?php /*if (!empty($cities[$user['city_id']])): */ ?>
                        <p style="color: #fff;"><?php /* = $cities[$user['city_id']] */ ?></p>
                    <?php /*endif; */ ?>
                </div>
            </div>-->
            <div class="col-md-auto d-none d-md-block text-right">
                <div class="top-header-right">
                    <?php if (isset($_SESSION['user'])): ?>
                        <div class="form-inline">
                            <?php if ($_SESSION['user']['name'] == 'Contractor'): ?>
                                <div id="menu_user" class="dropdown">
                                    <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                       data-toggle="dropdown" aria-haspopup="true"
                                       aria-expanded="false"><u>Olá, <?= $_SESSION['user']['name'] ?>!</u></a>
                                    <div class="dropdown-menu main-submenu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item" href="javascript:void(0)"
                                           onclick="set_profile();">Editar perfil</a>
                                        <a class="dropdown-item" href="contact.php">Fale conosco</a>
                                        <!--                                    <a class="dropdown-item"-->
                                        <!--                                       href="-->
                                        <?php //echo BASE_URL . 'User.php/logout' ?><!--">Logout</a>-->
                                    </div>
                                </div>
                            <?php elseif ($_SESSION['user']['role'] == 'Company'): ?>
                                <a href="area-da-empresa.php" style="color:#fff;"><u>Área da empresa</u></a>&emsp;
                            <?php elseif ($_SESSION['user']['role'] == 'Contractor'): ?>
                                <a href="javascript:void(0)" onclick="set_profile();"
                                   style="color:#fff;"><u>Meu perfil</u></a>&emsp;
                            <?php elseif ($_SESSION['user']['role'] == 'Professional'): ?>
                                <a href="about.php" style="color:#fff;"><u>Área do profissional</u></a>&emsp;
                            <?php else: ?>
                                <a href="javascript:void(0)" onclick="set_profile();"
                                   style="color:#fff;"><u><?= mb_strimwidth($_SESSION['user']['name'], 0, 7, '...') ?></u></a>&emsp;
                            <?php endif; ?>
                            <a href="<?= BASE_URL . 'User.php/logout' ?>"><u>Sair</u></a>
                        </div>
                    <?php else: ?>
                        <a href="javascript:void(0)" data-toggle="modal" data-target="#modal_login" style="color:#fff;"><u>Entrar</u></a>|
                        <a href="javascript:void(0)" data-toggle="modal" data-target="#modal_register"
                           style="color:#fff;"><u>Cadastre-se grátis</u></a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-auto d-block d-md-none" style="padding: 0 0 0 5px;">
                <div class="top-header-left" style="text-align:left !important; line-height: 20px;">
                    <div class="btn btn-link logo">
                        <a href="<?= BASE_URL ?>"><img
                                    src="<?= BASE_URL ?>assets/uploads/<?= $logo ?>" alt=""></a>
                    </div>
                    <span class="text-light">|</span>
                    <a class="btn btn-outline-light btn-sm text-center btn_home" href="<?= BASE_URL ?>"><i
                                class="fa fa-home text-light"></i></a>
                    <a class="btn btn-outline-light btn-sm text-center btn_home" href="
                    <?= BASE_URL ?>contact"><i class="fa fa-envelope text-light"></i></a>
                    <!--<a class="btn btn-outline-light btn-sm mx-1 text-center btn_home"
                       href="<?php /*echo BASE_URL; */ ?>como-funciona.php"><i
                                class="fa fa-question text-light"></i></a>-->
                    <?php if (isset($_SESSION['user'])): ?>
                        <?php if ($_SESSION['user']['role'] == 'Admin'): ?>
                            <a href="admin" target="_blank" style="color:#fff; font-size: 11px;"><u>Área
                                    admin</u></a>&emsp;
                        <?php elseif ($_SESSION['user']['role'] == 'Company'): ?>
                            <!--                            <a href="privacy-policy.php" style="color:#fff; font-size: 11px;"><u>Área emp.</u></a>&emsp;-->
                        <?php elseif ($_SESSION['user']['role'] == 'Purchaser' or $_SESSION['user']['role'] == 'Customer'): ?>
                            <a href="disclaimer" style="color:#fff; font-size: 11px;"><u>Área do
                                    comprador</u></a>&emsp;
                        <?php elseif ($_SESSION['user']['role'] == 'Professional'): ?>
                            <!--                            <a href="about.php" style="color:#fff; font-size: 11px;"><u>Área prof.</u></a>&emsp;-->
                            <!--                            <a href="curriculum-vitae.php" style="color:#fff; font-size: 11px;"><u>Cadastrar CV</u></a>-->
                        <?php endif; ?>
                        <a href="privacy-policy?tab=1" class="mx-1"
                           style="color:#fff; font-size: 11px;"><u>Plantões</u></a>
                        <a href="central-vagas?tab=1" style="color:#fff; font-size: 11px;"><u>Vagas</u></a>
                        <a href="cursos.php" class="mx-1" style="color:#fff; font-size: 11px;"><u>Cursos</u></a>
                        <!--<a href="javascript::void(0);" data-toggle="modal" data-target="#modal_search_vacancies"
                           style="color:#fff; font-size: 11px;"><u>Vagas</u></a>-->
                    <?php else: ?>
                        <a href="privacy-policy?tab=1" data-toggle="modal" data-target="#modal_unauthorized"
                           style="color:#fff; font-size: 10px;" class="mx-1"
                           data-redirect="privacy-policy?tab=1"><u>Plantões</u></a>
                        <a href="javascript::void(0);" data-toggle="modal" data-target="#modal_unauthorized"
                           style="color:#fff; font-size: 10px;" data-redirect="central-vagas?tab=1"><u>Vagas</u></a>
                        <a href="javascript::void(0);" data-toggle="modal" data-target="#modal_unauthorized"
                           style="color:#fff; font-size: 10px;" class="mx-1" data-redirect="cursos"><u>Cursos</u></a>
                    <?php endif; ?>
                    <!--<a href="javascript:void(0)" data-toggle="modal" data-target="#modal_unauthorized"
                       style="color:#fff; font-size: 11px;">
                        <u>Cadastrar CV</u></a>-->
                </div>
            </div>
            <div class="col d-block d-md-none" style="padding: 0 10px 0 0;">
                <div class="top-header-right" style="text-align:right !important; line-height: 30px;">
                    <?php if (isset($_SESSION['user'])): ?>
                        <div class="form-inline">
                            <!--<div id="menu_user" class="dropdown">
                                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                   data-toggle="dropdown" aria-haspopup="true" style="color:#fff; font-size: 11px;"
                                   aria-expanded="false"><u><?php /*echo mb_strimwidth($_SESSION['user']['name'], 0, 15, '...'); */ ?></u></a>
                                <div class="dropdown-menu main-submenu" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item" href="javascript:void(0)"
                                       onclick="set_profile();">Editar perfil</a>
                                    <a class="dropdown-item" href="contact.php">Fale conosco</a>
                                    <a class="dropdown-item"
                                       href="<?php /*echo BASE_URL . 'User.php/logout'; */ ?>">Logout</a>
                                </div>
                            </div>&emsp;-->
                            <?php if ($_SESSION['user']['role'] == 'Company'): ?>
                                <a href="area-da-empresa.php" style="color:#fff; font-size: 11px;"><u>Área
                                        empresa</u></a>&emsp;
                            <?php elseif ($_SESSION['user']['role'] == 'Contractor'): ?>
                                <a href="javascript:void(0)" onclick="set_profile();"
                                   style="color:#fff; font-size: 11px;"><u>Meu perfil</u></a>&emsp;
                            <?php elseif ($_SESSION['user']['role'] == 'Professional'): ?>
                                <a href="about.php" style="color:#fff; font-size: 11px;"><u>Área profissional</u></a>
                            <?php else: ?>
                                <a href="javascript:void(0)" onclick="set_profile();"
                                   style="color:#fff; font-size: 11px;"><u><?= mb_strimwidth($_SESSION['user']['name'], 0, 7, '...') ?></u></a>&emsp;
                            <?php endif; ?>
                            <a href="<?= BASE_URL . 'User.php/logout' ?>"
                               style="color:#fff; font-size: 11px;"><u>Sair</u></a>
                        </div>
                    <?php else: ?>
                        <a href="javascript:void(0)" data-toggle="modal" data-target="#modal_login"
                           style="color:#fff; font-size: 10px;"><u>Entrar</u></a>
                        <a href="javascript:void(0)" data-toggle="modal" data-target="#modal_register"
                           style="color:#fff; font-size: 10px;"><u>Cadastre-se</u></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php if (false and isset($_SESSION['user'])): ?>
    <div class="container">
        <div class="row w-100">
            <div class="col text-right">
                <small><?= $_SESSION['user']['name'] ?> <span class="text-success">on</span></small>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="container d-none">
    <div id="slicknav"></div>

    <?php if (false and !empty($cities[$user['city_id']])): ?>
        <div class="row d-block d-md-none pr-3" style="position: relative; top: -8px; height: 16px;">
            <div class="col text-right">
                <!--<small><strong><a href="javascript:void(0)"
                onclick="set_profile();"><u><?php /*= $user['name'] */ ?></u></a></strong></small><br>-->
                <!--            <small><strong>--><?php //= $cities[$user['city_id']] ?><!--</strong></small>-->
            </div>
        </div>
    <?php endif; ?>
</div>

<!--Menu Start-->
<div class="menu-area d-none">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-auto d-none d-lg-block">
                <!--<div class="logo">
                    <a href="<?php /*echo BASE_URL; */ ?>"><img
                                src="<?php /*echo BASE_URL; */ ?>assets/uploads/<?php /*echo $logo; */ ?>" alt=""></a>
                </div>-->
                <div class="localization">
                    <?php
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, 'https://ipinfo.io/' . ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0') . '/json');
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 60);
                    $ipInfo = json_decode(curl_exec($ch));
                    curl_close($ch);

                    $resultado = $ipInfo->city ?? '';

                    if (isset($ipInfo->region)) {
                        $resultado .= ' - ' . $ipInfo->region;
                    }
                    if (isset($ipInfo->country)) {
                        $resultado .= ', ' . Locale::getDisplayRegion('-' . $ipInfo->country, 'pt-br');
                    }

                    ?>
                </div>
            </div>
            <div class="col col-lg">
                <div class="menu">
                    <ul id="nav" class="main-menu">
                        <?php
                        $statement = $pdo->prepare("SELECT * FROM tbl_page");
                        $statement->execute();
                        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($result as $row) {
                            if ($row['page_id'] == 1 and $row['status'] == 'Active') {
                                $page_name_about = $row['page_name'];
                            }
                            if ($row['page_id'] == 2 and $row['status'] == 'Active') {
                                $page_name_contact = $row['page_name'];
                            }
                            if ($row['page_id'] == 3 and $row['status'] == 'Active') {
                                $page_name_faq = $row['page_name'];
                            }
                            if ($row['page_id'] == 4 and $row['status'] == 'Active') {
                                $page_name_blog = $row['page_name'];
                            }
                            if ($row['page_id'] == 5 and $row['status'] == 'Active') {
                                $page_name_testimonial = $row['page_name'];
                            }
                            if ($row['page_id'] == 6 and $row['status'] == 'Active') {
                                $page_name_privacy = $row['page_name'];
                            }
                            if ($row['page_id'] == 7 and $row['status'] == 'Active') {
                                $page_name_terms = $row['page_name'];
                            }
                            if ($row['page_id'] == 8 and $row['status'] == 'Active') {
                                $page_name_disclaimer = $row['page_name'];
                            }
                            if ($row['page_id'] == 9 and $row['status'] == 'Active') {
                                $page_name_plans = $row['page_name'];
                            }
                        }
                        ?>

                        <li><a href="<?= BASE_URL ?>">Home</a></li>

                        <?php if (isset($page_name_about)): ?>
                            <!--<li><a href="<?php /*echo BASE_URL; */ ?>como-funciona.php"><?php /*echo $page_name_about; */ ?></a>
                            </li>-->
                            <!--<li>
                                <a style="cursor: pointer;"><?php /*echo $page_name_about; */ ?></a>
                                <ul class="main-submenu">
                                    <?php
                            /*                                    foreach ($submenuAbout as $k => $submenu) {
                                                                    if ($submenu['menu_url'] == 'search-result' or empty($submenu['menu_private_access'])) {
                                                                        $request = '?kw=&lc=&ct=&cp=';
                                                                    } else {
                                                                        $request = '';
                                                                    }
                                                                    $suffix = strstr($submenu['menu_url'], '?tab=') === false ? '.php' : '';

                                                                    if ($user['role'] == 'Professional') {
                                                                        echo '<li><a href="' . BASE_URL . $submenu['menu_url'] . $suffix . $request . '">' . $submenu['menu_name'] . '</a></li>';
                                                                    } elseif ($user['role'] == 'Company') {
                                                                        echo '<li><a href="javascript:void(0)" style="cursor: not-allowed;">' . $submenu['menu_name'] . '</a></li>';
                                                                    } else {
                                                                        echo '<li><a href="javascript:void(0)" data-toggle="modal" data-target="#modal_unauthorized">' . $submenu['menu_name'] . '</a></li>';
                                                                    }
                                                                }
                                                                */ ?>
                                </ul>
                            </li>-->
                        <?php endif; ?>

                        <?php if (isset($page_name_disclaimer)): ?>
                            <li>
                                <a style="cursor: pointer;"><?= $page_name_disclaimer ?></a>
                                <ul class="main-submenu">
                                    <?php foreach ($submenuDisclaimer as $k => $submenu):
                                        $request = $submenu['menu_private_access'] ? '' : '?kw=&lc=&ct=&cp=';
                                        $suffix = !str_contains($submenu['menu_url'], '?tab=') ? '.php' : '';
                                        ?>
                                        <li>
                                            <?php if ($user['role'] == 'Company'): ?>
                                                <a href="<?= BASE_URL . $submenu['menu_url'] . $suffix . $request ?>"><?= $submenu['menu_name'] ?></a>
                                            <?php elseif ($user['role'] == 'Professional'): ?>
                                                <a href="javascript:void(0)"
                                                   style="cursor: not-allowed;"><?= $submenu['menu_name'] ?></a>
                                            <?php else: ?>
                                                <a href="javascript:void(0)" data-toggle="modal"
                                                   data-target="#modal_unauthorized"><?= $submenu['menu_name'] ?></a>
                                            <?php endif; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </li>
                        <?php endif; ?>

                        <?php if (isset($page_name_privacy)): ?>
                            <li>
                                <a style="cursor: pointer;"><?= $page_name_privacy ?></a>
                                <ul class="main-submenu">
                                    <?php foreach ($submenuPrivacy as $k => $submenu):
                                        $request = $submenu['menu_private_access'] ? '' : '?kw=&lc=&ct=&cp=';
                                        $suffix = !str_contains($submenu['menu_url'], '?tab=') ? '.php' : '';
                                        ?>
                                        <li>
                                            <?php if ($user['role'] == 'Company'): ?>
                                                <a href="<?= BASE_URL . $submenu['menu_url'] . $suffix . $request ?>"><?= $submenu['menu_name'] ?></a>
                                            <?php elseif ($user['role'] == 'Professional'): ?>
                                                <a href="javascript:void(0)"
                                                   style="cursor: not-allowed;"><?= $submenu['menu_name'] ?></a>
                                            <?php else: ?>
                                                <a href="javascript:void(0)" data-toggle="modal"
                                                   data-target="#modal_unauthorized"><?= $submenu['menu_name'] ?></a>
                                            <?php endif; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </li>
                        <?php endif; ?>

                        <?php if (isset($page_name_plans)): ?>
                            <li><a href="<?= BASE_URL ?>plans.php"><?= $page_name_plans ?></a></li>
                        <?php endif; ?>

                        <?php if (isset($page_name_faq)): ?>
                            <li>
                                <?php if (isset($_SESSION['user'])): ?>
                                    <a href="<?= BASE_URL ?>contratar-cuidador.php"><?= $page_name_faq ?></a>
                                <?php else: ?>
                                    <a role="link" style="cursor: pointer;" data-toggle="modal"
                                       data-target="#modal_unauthorized"
                                       data-redirect="contratar-cuidador"><?= $page_name_faq ?></a>
                                <?php endif; ?>
                            </li>
                        <?php endif; ?>

                        <?php if (isset($page_name_testimonial)): ?>
                            <li>
                                <?php if (isset($_SESSION['user'])): ?>
                                    <a href="<?= BASE_URL ?>quero-ser-cuidador.php"><?= $page_name_testimonial ?></a>
                                <?php else: ?>
                                    <a role="link" style="cursor: pointer;" data-toggle="modal"
                                       data-target="#modal_unauthorized"
                                       data-redirect="quero-ser-cuidador"><?= $page_name_testimonial ?></a>
                                <?php endif; ?>
                            </li>
                        <?php endif; ?>

                        <?php if (isset($page_name_blog)): ?>
                            <li><a href="<?= BASE_URL ?>news.php"><?= $page_name_blog ?></a></li>
                        <?php endif; ?>

                        <?php if (isset($page_name_terms)): ?>
                            <li>
                                <a href="<?= BASE_URL ?>terms-and-conditions.php"><?= $page_name_terms ?></a>
                            </li>
                        <?php endif; ?>

                        <?php if (isset($page_name_contact)): ?>
                            <li>
                                <a href="<?= BASE_URL; ?>contact.php"><?= $page_name_contact ?></a>
                            </li>


                            <!--<li>
                                <a style="cursor: pointer;"><?php /*echo $page_name_contact; */ ?></a>
                                <ul class="main-submenu dropdown-menu-right">
                                    <li><a href="<?php /*echo BASE_URL; */ ?>contact.php">Página de contato</a></li>
                                    <li><a href="tel:<?php /*echo $top_bar_phone; */ ?>"><i
                                                    class="fa fa-phone"></i> <?php /*echo $top_bar_phone; */ ?></a>
                                    </li>
                                    <li class="text-nowrap"><a href="mailto:<?php /*echo $top_bar_email; */ ?>"><i
                                                    class="fa fa-envelope-o"></i>
                                            <?php /*echo $top_bar_email; */ ?> </a></li>
                                </ul>
                            </li>-->
                        <?php endif; ?>

                        <div class="d-block d-md-none" style="background-color: #eee;">
                            <li role="separator" class="divider"></li>
                            <?php if (isset($_SESSION['user'])): ?>
                                <li><a href="javascript:void(0)" onclick="set_profile();">Editar perfil</a></li>
                                <li><a href="<?= BASE_URL . 'User.php/logout' ?>">Sair</a></li>
                            <?php else: ?>
                                <li><a href="#" data-toggle="modal" data-target="#modal_login">Entrar</a></li>
                                <li><a href="#" data-toggle="modal" data-target="#modal_register">Cadastre-se</a>
                                </li>
                            <?php endif; ?>
                        </div>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modal_login" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title login" style="color: <?= '#' . $color_front_end ?>">Entrar no portal</h4>
                <h4 class="modal-title forget_password">Recuperar senha</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form_login" action="#" method="post" class="login">
                    <?php $csrf->echoInputField(); ?>
                    <input type="hidden" name="redirect"/>
                    <div class="form-group">
                        <label for="form_login_email"></label>
                        <input type="email" name="email" id="form_login_email" class="form-control"
                               placeholder="E-mail">
                        <span class="help-block text-danger"></span>
                    </div>
                    <div class="form-group">
                        <label for="form_login_password"></label>
                        <input type="password" name="password" id="form_login_password" class="form-control"
                               placeholder="Senha">
                        <span class="help-block text-danger"></span>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember_me" name="remember_me">
                        <label class="form-check-label" for="remember_me">Manter-me conectado</label>
                    </div>
                </form>

                <form id="form_forget_password" action="#" method="post" class="forget_password">
                    <?php $csrf->echoInputField(); ?>
                    <p>Receba em sua caixa de e-mail um link exclusivo para a página de reconfiguração da sua senha.</p>
                    <div class="form-group">
                        <label for="form_forget_password_email"></label>
                        <input type="email" class="form-control" name="email" id="form_forget_password_email"
                               placeholder="E-mail de recuperação de senha">
                        <span class="help-block text-danger"></span>
                    </div>
                </form>
            </div>
            <div class="modal-footer justify-content-between">
                <div>
                    <div class="login">
                        <a href="javascript:void(0)" onclick="go_to_forget_password()"><u>Esqueceu sua
                                senha?</u></a>
                    </div>
                    <div class="forget_password">
                        <a href="javascript:void(0)" onclick="go_to_login()"><i
                                    class="fa fa-arrow-left"></i> <u>Voltar ao portal</u></a>
                    </div>
                </div>
                <div>
                    <div class="login">
                        <button type="button" class="btn btn-primary" onclick="login();">Entrar</button>
                    </div>
                    <div class="forget_password">
                        <button type="button" class="btn btn-primary" onclick="forget_password();">Enviar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modal_register" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header justify-content-center"
                 style="border-bottom: 0; background: #fff; color: <?= '#' . $color_front_end ?>">
                <h2 class="modal-title d-none d-sm-block" style="font-family: inherit; font-weight: bold;">
                    CarePeople</h2>
                <div class="modal-title d-block d-sm-none">
                    <h4 style="font-family: inherit; font-weight: bold;">CarePeople</h4>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 0 1rem;">
                <form id="form_register" action="#" method="post">
                    <?php $csrf->echoInputField(); ?>

                    <div class="row">
                        <div class="col-12 col-sm-auto">
                            <label style="font-weight:bold; color: <?= '#' . $color_front_end ?>">Selecione o
                                seu perfil:</label>
                        </div>
                        <div class="col-12 col-sm-auto">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="user_type" id="role_professional"
                                       value="Professional" checked>
                                <label class="form-check-label" for="role_professional">Prestador de serviços</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="user_type" id="role_contractor"
                                       value="Contractor">
                                <label class="form-check-label" for="role_contractor">Contratante/Comprador</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="user_type" id="role_company"
                                       value="Company">
                                <label class="form-check-label" for="role_company">Fornecedor de produtos</label>
                            </div>
                        </div>
                        <!--<div class="col-12 col-sm">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="user_type"
                                       id="role_professional_contractor"
                                       value="Professional-contractor">
                                <label class="form-check-label" for="role_professional_contractor">Prestador de serviços
                                    e Cliente</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="user_type"
                                       id="role_professional_company"
                                       value="Professional-company">
                                <label class="form-check-label" for="role_professional_company">Prestador de serviços e
                                    Fornecedor de produtos</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="user_type"
                                       id="role_contractor_company"
                                       value="Contractor-company">
                                <label class="form-check-label" for="role_contractor_company">Cliente e Fornecedor de
                                    produtos</label>
                            </div>
                        </div>-->
                    </div>
                    <hr>
                    <!--<h6 id="label_company" class="text-danger" style="margin-bottom: .8rem; font-weight: bold;">Crie o
                        cadastro básico de sua empresa aqui; faça login na plataforma e complemente seu cadastro em sua
                        área de trabalho.</h6>-->
                    <div class="row">
                        <div class="col-12 col-md">
                            <label for="form_register_name">Nome *</label>
                            <input type="text" class="form-control" name="name" id="form_register_name"
                                   placeholder="Nome">
                            <span class="help-block text-danger"></span>
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="form_register_ip_code">CEP (somente números)</label>
                            <input type="text" name="zip_code" id="form_register_ip_code" class="form-control zip_code"
                                   value="">
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>

                    <!--<div class="row">
                        <div class="col-auto">
                            <label for="form_register_state_id">Estado</label>
                            <select name="state_id" id="form_register_state_id" class="form-control" onchange="search_cities_register()">
                                <option value="">--</option>
                                <?php
                    /*                                foreach ($statesCode as $stateId => $stateCode) {
                                                        echo '<option value="' . $stateId . '">' . $stateCode . '</option>';
                                                    }
                                                    */ ?>
                            </select>
                            <span class="help-block text-danger"></span>
                        </div>

                        <?php /*if (empty($_SESSION['user'])): */ ?>
                            <div class="col">
                                <label for="form_register_city_id">Cidade</label>
                                <select name="city_id" id="form_register_city_id" class="form-control">
                                    <option value="">Cidade</option>
                                </select>
                                <span class="help-block text-danger"></span>
                            </div>
                        <?php /*endif; */ ?>

                        <div class="col-12 col-md">
                            <label for="form_register_neighborhood">Bairro</label>
                            <input type="text" class="form-control" name="neighborhood" id="form_register_neighborhood" placeholder="Bairro">
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>-->

                    <div class="row">
                        <!--<div class="col-12 col-md register_rg">
                            <label for="form_register_rg">RG (somente números)</label>
                            <input type="text" class="form-control rg" name="rg" id="form_register_rg" placeholder="RG">
                            <span class="help-block text-danger"></span>
                        </div>

                        <div class="col-12 col-md register_cnpj">
                            <label for="form_register_cnpj">CNPJ</label>
                            <input type="text" class="form-control cnpj" name="cnpj" id="form_register_cnpj" placeholder="CNPJ">
                            <span class="help-block text-danger"></span>
                        </div>-->
                        <div class="col-12 col-md">
                            <label for="form_register_phone">Telefone (WhatsApp)</label>
                            <input type="text" class="form-control" name="phone" id="form_register_phone"
                                   placeholder="Telefone">
                            <span class="help-block text-danger"></span>
                        </div>
                        <div class="col-12 col-md">
                            <label for="form_register_email">E-mail *</label>
                            <input type="email" class="form-control" name="email" id="form_register_email"
                                   placeholder="E-mail">
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 col-md">
                            <label for="form_register_password">Senha *</label>
                            <input type="password" class="form-control" name="password" id="form_register_password"
                                   placeholder="Senha"
                                   autocomplete="new-password">
                            <span class="help-block text-danger"></span>
                        </div>

                        <div class="col-12 col-md">
                            <label for="form_register_confirm_password">Confirmar senha *</label>
                            <input type="password" class="form-control" name="confirm_password"
                                   id="form_register_confirm_password"
                                   placeholder="Senha"
                                   autocomplete="new-password">
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>

                    <!--<div class="row">
                        <div class="col-12 col-md">
                            <label for="form_register_phone">Telefone (WhatsApp)</label>
                            <input type="text" class="form-control" name="phone" id="form_register_phone" placeholder="Telefone">
                            <span class="help-block text-danger"></span>
                        </div>

                        <div class="col-12 col-md">
                            <label for="form_register_source">Como ficou sabendo</label>
                            <select class="form-control" name="source" id="form_register_source">
                                <option value="Facebook">Facebook</option>
                                <option value="Instagram">Instagram</option>
                                <option value="Twitter">Twitter</option>
                                <option value="Google">Google</option>
                                <option value="YouTube">YouTube</option>
                                <option value="Portal de notícias">Portal de notícias</option>
                                <option value="Amigos">Amigos</option>
                                <option value="Família">Família</option>
                                <option value="TV">TV</option>
                                <option value="Rádio">Rádio</option>
                                <option value="Jornal">Jornal</option>
                            </select>
                            <span class="help-block text-danger"></span>
                        </div>
                    </div>-->

                    <div class="checkbox">
                        <br>
                        <label for="form_register_terms_and_conditions">
                            <input type="checkbox" name="terms_and_conditions" id="form_register_terms_and_conditions">
                            Concordo com a &nbsp;<a
                                    href="<?= BASE_URL . 'politicas-de-privacidade.php' ?>" target="_blank"><u>política
                                    de privacidade</u></a> e &nbsp;<a
                                    href="<?= BASE_URL . 'terms-and-conditions.php' ?>" target="_blank"><u>termos de
                                    uso</u></a> da plataforma CarePeople *
                            <span class="help-block text-danger"></span>
                        </label>
                        <p>Ao concordar com nossa política de privacidade e termos de uso, eu dou meu consentimento para
                            que a plataforma utilize meus dados pessoais nos termos da Lei Geral de Proteção de Dados
                            (LGPD).</p>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button id="btn_register" type="button" class="btn btn-primary" onclick="register();" disabled>
                    Cadastrar
                </button>
            </div>
        </div>
    </div>
</div>

<div id="modal_unauthorized" class="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Aviso</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Para usar os serviços gratuitos do portal, é necessário cadastrar-se ou fazer login.</p>
                <!--<div class="row justify-content-around">
                    <div class="col">
                        <button type="button" class="btn btn-primary btn-block" data-dismiss="modal" data-toggle="modal"
                                data-target="#modal_login">Já sou cadastrado - Entrar
                        </button>
                    </div>
                    <div class="col">
                        <button type="button" class="btn btn-primary btn-block" data-dismiss="modal" data-toggle="modal"
                                data-target="#modal_register">Quero me cadastrar
                        </button>
                    </div>
                </div>-->

                <div class="row">
                    <div class="col-12 col-md-6">
                        <button id="aa" type="button" class="btn btn-primary btn-block" data-dismiss="modal"
                                data-toggle="modal"
                                data-target="#modal_login" data-redirect="">Já sou cadastrado - Entrar
                        </button>
                        <br>
                    </div>
                    <div class="col-12 col-md-6">
                        <button type="button" class="btn btn-primary btn-block" data-dismiss="modal" data-toggle="modal"
                                data-target="#modal_register">Quero me cadastrar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!--<div id="modal_search_vacancies" class="modal fade" tabindex="-1" data-backdrop="static" role="dialog"
     style="padding: 0 17px;">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 1.2rem;">
            <div class="modal-header">
                <h4 class="modal-title text-center">
                    <span id="welcome_username" class="text-primary">PORTAL DE VAGAS CAREPEOPLE</span>
                </h4>
            </div>
            <div class="modal-body text-center">
                <p style="font-size: 18px;">Preencha os campos para buscar sua nova colocação</p>
                <form id="form_search_vacancies" class="form-horizontal">
                    <div class="form-row">
                        <div class="form-group col-12 col-md">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                <span class="input-group-text bg-white">
                                    <i class="fa fa-user"></i>
                                </span>
                                </div>
                                <input autocomplete="off" type="text" name="kw" class="form-control" value="">
                            </div>
                        </div>
                        <div class="form-group col-12 col-md">
                            <div class="row">
                                <div class="col">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                <span class="input-group-text bg-white">
                                    <i class="fa fa-map-marker"></i>
                                </span>
                                        </div>
                                        <input autocomplete="off" type="text" name="lc" class="form-control" value="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button id="btn_search_vacancies" type="button" class="btn btn-primary" value=""
                        onclick="search_vacancies();">
                    Procurar oportunidades
                </button>
                <button type="button" class="btn btn-default" data-dismiss="modal">
                    Cancelar
                </button>
            </div>
        </div>
    </div>
</div>-->

<div id="modal_welcome_new_user" class="modal fade" tabindex="-1" data-backdrop="static" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><span id="welcome_username" class="text-primary">Caro usuário</span></h4>
            </div>
            <div class="modal-body">
                <p style="font-size: 18px;">Seja <span id="welcome_status">bem-vindo</span> ao Portal "CarePeople". A
                    partir desse momento, seus serviços e/ou produtos serão divulgados nas principais redes sociais por
                    meio de nosso Portal.</p>
                <p style="font-size: 18px;">Nosso objetivo é aproximar você a potenciais contratantes de seus serviços
                    ou compradores de seus produtos.</p>
                <p style="font-size: 18px;">Sua opinião é muito importante para nós. Fale conosco sempre que
                    desejar.</p>
                <br>
                <p style="font-size: 18px;">Para entrar na plataforma, faça o login.</p>
            </div>
            <div class="modal-footer">
                <button id="welcome_role" type="button" class="btn btn-primary" value="" onclick="welcome(this);">
                    Fechar
                </button>
            </div>
        </div>
    </div>
</div>

<div id="modal_profile" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Cadastro do usuário</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs">
                        <?php if ($user['role'] == 'Contractor'): ?>
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#user_info" role="tab"
                                   aria-controls="user_info" aria-selected="false"><h6>Meus dados</h6></a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $user['role'] != 'Contractor' ? 'active' : '' ?>"
                               data-toggle="tab" href="#user_account" role="tab"
                               aria-controls="user_account" aria-selected="false"><h6>Dados de acesso</h6></a>
                        </li>
                        <?php if (in_array($user['role'], ['Company', 'Professional'])): ?>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#user_profile" role="tab"
                                   aria-controls="user_profile" aria-selected="true"><h6>Foto/vídeo</h6></a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item text-right text-nowrap d-none d-md-block">
                            <button id="btn_delete_user_account" type="button" class="btn btn-danger"
                                    style="margin-left: 200%;" onclick="delete_user_account();">Excluir conta
                            </button>
                        </li>
                        <li class="nav-item text-right text-nowrap d-block d-md-none">
                            <button id="btn_delete_user_account" type="button" class="btn btn-danger"
                                    style="margin-left: 15%;" onclick="delete_user_account();">Excluir conta
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade <?= $user['role'] == 'Contractor' ? 'show active' : '' ?>"
                             id="user_info" role="tabpanel" aria-labelledby="user_info_tab">
                            <form id="form_user_info" method="post">
                                <div class="form-group">
                                    <label for="form_user_info_name">Nome *</label>
                                    <input type="text" class="form-control" name="name" id="form_user_info_name"
                                           placeholder="Nome" value="<?= $user['name'] ?>">
                                    <span class="help-block text-danger"></span>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md">
                                        <label for="form_user_info_zip_code">CEP (somente números) *</label>
                                        <input type="text" class="form-control zip_code" name="zip_code"
                                               id="form_user_info_zip_code" placeholder="CEP"
                                               value="<?= $user['zip_code'] ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <!--<div class="col-auto col-md-3 align-self-end">
                                        <button id="btn_find_zip_code" type="button"
                                                class="btn btn-primary"
                                                onclick="find_zip_code()"><i class="fa fa-search"></i> Validar CEP
                                        </button>
                                    </div>-->
                                    <div class="col-12 col-md">
                                        <label for="form_user_info_phone">Telefone (DDD + número)</label>
                                        <input type="text" class="form-control" name="phone" id="form_user_info_phone"
                                               placeholder="Telefone (DDD + número)"
                                               value="<?= $user['phone'] ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-auto">
                                        <label for="form_user_info_state_id">Estado</label>
                                        <select class="form-control" name="state_id" id="form_user_info_state_id"
                                                onchange="search_cities_profile();">
                                            <option value=""<?= strlen($user['state_id'] ?? '') == 0 ? ' selected' : '' ?>>
                                                Estado
                                            </option>
                                            <?php foreach ($statesCode as $stateId => $stateCode): ?>
                                                <option value="<?= $stateId ?>"<?= ($user['state_id'] === $stateId ? ' selected' : '') ?>><?= $stateCode ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                    <div class="col">
                                        <label for="form_user_info_city_id">Cidade</label>
                                        <select class="form-control" name="city_id" id="form_user_info_city_id">
                                            <option value=""<?= strlen($user['city_id'] ?? '') == 0 ? ' selected' : '' ?>>
                                                Cidade
                                            </option>
                                            <?php foreach ($cities as $cityId => $cityName): ?>
                                                <option value="<?= $cityId ?>"<?= ($user['city_id'] === $cityId ? ' selected' : '') ?>><?= $cityName ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <!--<div class="col-12 col-sm">
                                        <label for="">Bairro</label>
                                        <input type="text" class="form-control" name="neighborhood"
                                               value="<?php /*echo $user['neighborhood']; */ ?>">
                                        <span class="help-block text-danger"></span>
                                    </div>-->
                                    <div class="col-12 col-md">
                                        <label for="form_user_info_source">Como ficou sabendo</label>
                                        <select class="form-control" name="source" id="form_user_info_source">
                                            <option value="Facebook">Facebook</option>
                                            <option value="Instagram">Instagram</option>
                                            <option value="Twitter">Twitter</option>
                                            <option value="Google">Google</option>
                                            <option value="YouTube">YouTube</option>
                                            <option value="Portal de notícias">Portal de notícias</option>
                                            <option value="Amigos">Amigos</option>
                                            <option value="Família">Família</option>
                                            <option value="TV">TV</option>
                                            <option value="Rádio">Rádio</option>
                                            <option value="Jornal">Jornal</option>
                                        </select>
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>

                                <?php if ($user['role'] == 'Contractor'): ?>
                                    <!--<div class="row">
                                        <div class="col">
                                            <label for="form_user_info_mother_name">Nome da mãe</label>
                                            <input type="text" id="form_user_info_mother_name" name="mother_name"
                                                   class="form-control"
                                                   value="<?php /*= $user['mother_name'] */ ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                    </div>-->
                                <?php endif; ?>

                                <!--<div class="row">
                                    <?php /*if ($user['role'] == 'Company'): */ ?>
                                        <div class="col-12 col-sm">
                                            <label for="form_user_info_cnpj">CNPJ</label>
                                            <input type="text" class="form-control cnpj" name="cnpj" id="form_user_info_cnpj" placeholder="CNPJ"
                                                   value="<?php /*echo $user['cnpj']; */ ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                    <?php /*else: */ ?>
                                        <div class="col">
                                            <label for="form_user_info_rg">RG (somente números)</label>
                                            <input type="text" class="form-control rg" name="rg" id="form_user_info_rg" placeholder="RG"
                                                   value="<?php /*echo $user['rg']; */ ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-12 col-md">
                                            <label for="form_user_info_expedition_date">Data de expedição</label>
                                            <input type="text" id="expedition_date" name="expedition_date" id="form_user_info_expedition_date"
                                                   class="form-control text-center date" placeholder="dd/mm/aaaa"
                                                   value="<?php /*= !empty($user['expedition_date']) ? date('d/m/Y', strtotime($user['expedition_date'])) : '' */ ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col">
                                            <label for="form_user_info_emitter_organ">Órgão emissor</label>
                                            <input type="text" id="emitter_organ" name="emitter_organ" id="form_user_info_emitter_organ"
                                                   class="form-control"
                                                   value="<?php /*= $user['emitter_organ'] */ ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-auto">
                                            <label for="form_user_info_emitter_state_id">Estado emissor</label>
                                            <select name="emitter_state_id" id="form_user_info_emitter_state_id" class="form-control">
                                                <option value=""<?php /*= empty($user['emitter_state_id']) ? ' selected' : '' */ ?>>
                                                    Estado
                                                </option>
                                                <?php /*foreach ($statesCode as $stateId => $stateCode): */ ?>
                                                    <option value="<?php /*= $stateId */ ?>"<?php /*= $user['emitter_state_id'] == $stateId ? ' selected' : '' */ ?>><?php /*= $stateCode */ ?></option>
                                                <?php /*endforeach; */ ?>
                                            </select>
                                            <span class="help-block text-danger"></span>
                                        </div>
                                    <?php /*endif; */ ?>
                                </div>-->
                            </form>
                            <hr>
                            <button id="btn_save_user_info" type="button" class="btn btn-primary"
                                    onclick="save_user_info();">Salvar
                            </button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">
                                Cancelar
                            </button>
                        </div>
                        <div class="tab-pane fade <?= $user['role'] != 'Contractor' ? 'show active' : '' ?>"
                             id="user_account" role="tabpanel" aria-labelledby="user_account_tab">
                            <form id="form_user_account" method="post">
                                <div class="form-group">
                                    <label for="form_user_account_email">E-mail *</label>
                                    <input type="email" class="form-control" name="email" id="form_user_account_email"
                                           placeholder="E-mail"
                                           value="<?= $user['email'] ?? null ?>">
                                    <span class="help-block text-danger"></span>
                                </div>

                                <div class="form-group">
                                    <label for="form_user_account_password">Senha *</label>
                                    <input type="password" class="form-control password_profile" name="password"
                                           id="form_user_account_password"
                                           placeholder="Senha" autocomplete="new-password" disabled>
                                    <span class="help-block text-danger"></span>
                                </div>

                                <div class="form-group">
                                    <label for="form_user_account_confirm_password">Confirmar senha *</label>
                                    <input type="password" class="form-control password_profile"
                                           name="confirm_password" id="form_user_account_confirm_password"
                                           placeholder="Senha" autocomplete="new-password" disabled>
                                    <span class="help-block text-danger"></span>
                                </div>
                                <div class="row justify-content-between">
                                    <div class="col">
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" id="edit_password_profile" name="edit_password">
                                                Editar senha <span class="help-block text-danger"></span>
                                            </label>
                                        </div>
                                    </div>
                                    <!--                                    <div class="col text-right d-block d-md-none">-->
                                    <!--                                        <button id="btn_delete_user_account_2" type="button" class="btn btn-sm btn-primary"-->
                                    <!--                                                onclick="delete_user_account();">Excluir minha conta e dados-->
                                    <!--                                        </button>-->
                                    <!--                                    </div>-->
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col">
                                        <button id="btn_save_user_account" type="button" class="btn btn-primary"
                                                onclick="save_user_account();">Salvar
                                        </button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">
                                            Cancelar
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane fade" id="user_profile" role="tabpanel"
                             aria-labelledby="user_profile_tab">
                            <form id="form_user_profile" method="post" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="" class="col-sm-4 control-label">Foto Existente</label>
                                    <div class="col-sm-8">
                                        <img src="assets/uploads/<?= $user['photo'] ?>" class="existing-photo"
                                             style="height:80px;" alt="">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="" class="col-sm-4 control-label">Alterar foto</label>
                                    <div class="col-sm-8">
                                        <input type="file" name="photo" accept="image/*">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="" class="col-sm-4 control-label">Vídeo Existente</label>
                                    <div class="col-sm-8">
                                        <?php if ($user['video']): ?>
                                            <video width="240" height="180" controls>
                                                <source src="assets/uploads/<?= $user['video'] ?>">
                                                Your browser does not support the video tag.
                                            </video>
                                        <?php else: ?>
                                            <img src="assets/uploads/no-photo1.jpg"
                                                 class="existing-photo" style="height:80px;" alt="">
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="" class="col-sm-4 control-label">Alterar vídeo</label>
                                    <div class="col-sm-8">
                                        <input type="file" name="video" accept="video/*">
                                        <span class="help-block text-danger"></span>
                                    </div>
                                </div>
                            </form>
                            <hr>
                            <button id="btn_save_user_profile" type="button" class="btn btn-primary" value=""
                                    onclick="save_user_profile();">Salvar
                            </button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modal_boas_vindas" class="modal fade" tabindex="-1" data-backdrop="static" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><span id="welcome_username" class="text-primary uppercase">Bem vindos ao portal CarePeole</span>
                </h4>
            </div>
            <div class="modal-body">
                <p style="font-size: 18px;">Aqui você encontra:</p>
                <ul>
                    <li>
                        Profissionais das áreas da saúde e cuidados pessoais;
                    </li>
                </ul>
                <ul>
                    <li>
                        Produtos de saúde;
                    </li>
                </ul>
                <ul>
                    <li>
                        Cadastra plantões e encontra vagas de plantões;
                    </li>
                </ul>
                <ul>
                    <li>
                        Cadastra vagas e encontra vagas de emprego;
                    </li>
                </ul>
                <ul>
                    <li>
                        Encontra dicas de especialistas em saúde;
                    </li>
                </ul>
                <ul>
                    <li>
                        Encontra cursos gratuitos;
                    </li>
                </ul>
                <ul>
                    <li>
                        E muito mais.
                    </li>
                </ul>
                <p style="font-size: 18px;">Para acessar os serviços, basta se cadastrar e entrar.</p>
            </div>
            <div class="modal-footer">
                <div class="row">
                    <div class="col">
                        <button type="button" class="btn btn-primary btn-block text-nowrap" data-dismiss="modal"
                                data-toggle="modal" data-target="#modal_register">Cadastre-se gratuitamente
                        </button>
                    </div>
                    <div class="col">
                        <button id="welcome_role" type="button" class="btn btn-default" data-dismiss="modal">
                            Fechar
                        </button>
                        <br>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    var logo = '<a href="<?= BASE_URL ?>"><img src="<?= BASE_URL ?>assets/uploads/<?= $logo ?>" alt=""></a>';
</script>