<?php
ob_start();
include("inc/config.php");
include("inc/functions.php");
include("inc/CSRF_Protect.php");
$csrf = new CSRF_Protect();
$error_message = '';
$success_message = '';
$error_message1 = '';
$success_message1 = '';

// Check if the user is logged in or not
if (!isset($_SESSION['user']) or (isset($_SESSION['user']['role']) and $_SESSION['user']['role'] != 'Admin')) {
    header('location: login.php');
    exit;
}

// Getting data from the website settings table
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $favicon = $row['favicon'];
    $receive_email = $row['receive_email'];
    $color_back_end = $row['color_back_end'];
}

// Current Page Access Level check for all pages
$cur_page = substr($_SERVER["SCRIPT_NAME"], strrpos($_SERVER["SCRIPT_NAME"], "/") + 1);

if ($_SESSION['user']['role'] == 'Admin') {
//    if ($cur_page == 'user.php' || $cur_page == 'user-add.php' || $cur_page == 'user-edit.php' || $cur_page == 'user-delete.php') {
//        header('location: index.php');
//        exit;
//    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Admin Panel</title>

    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

    <link href="<?php echo BASE_URL; ?>assets/uploads/<?php echo $favicon; ?>" rel="shortcut icon" type="image/png">

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/ionicons.min.css">
    <link rel="stylesheet" href="css/datepicker3.css">
    <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/select2.min.css">
    <link rel="stylesheet" href="css/datatables.min.css">
    <link rel="stylesheet" href="css/jquery.fancybox.css">
    <link rel="stylesheet" href="css/AdminLTE.min.css">
    <link rel="stylesheet" href="css/_all-skins.min.css">
    <link rel="stylesheet" href="css/on-off-switch.css">
    <link rel="stylesheet" href="css/summernote.css">
    <link rel="stylesheet" href="css/tagsinput.css">
    <link rel="stylesheet" href="style.css">

    <style>
        .sidebar-menu > li > a,
        .sidebar-menu .treeview-menu > li > a {
            padding: 4px 5px 4px 15px;
            display: block;
        }

        .skin-blue .wrapper,
        .skin-blue .main-header .logo,
        .skin-blue .main-header .navbar,
        .skin-blue .main-sidebar,
        .content-header .content-header-right a,
        .content .form-horizontal .btn-success {
            background-color: # <?php echo $color_back_end; ?> !important;
        }

        .content-header .content-header-right a,
        .content .form-horizontal .btn-success {
            border-color: # <?php echo $color_back_end; ?> !important;
        }

        .content-header > h1,
        .content-header .content-header-left h1,
        h3 {
            color: # <?php echo $color_back_end; ?> !important;
        }

        .box.box-info,
        .nav-tabs-custom > .nav-tabs > li.active {
            border-top-color: # <?php echo $color_back_end; ?> !important;
        }

        .skin-blue .sidebar a {
            color: #fff !important;
        }

        .skin-blue .sidebar-menu > li > .treeview-menu {
            margin: 0 !important;
        }

        .skin-blue .sidebar-menu > li > a {
            border-left: 0 !important;
        }

    </style>

</head>

<body class="login-page hold-transition fixed skin-blue sidebar-mini">

<div class="wrapper">

    <header class="main-header">

        <a href="index.php" class="logo">
            <span class="logo-lg">CarePeople</span>
        </a>

        <nav class="navbar navbar-static-top">
            <div class="justify-content-start">
                <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
                    <span class="sr-only">Toggle navigation</span>
                </a>
                <span style="float:left;line-height:45px;color:#fff;padding-left:15px;font-size:18px;">Admin Panel</span>
            </div>


            <div class="navbar-custom-menu">
                <ul class="nav justify-content-end align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>" target="_blank">Visit Website</a>
                    </li>
                    <li class="nav-item dropdown user user-menu">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                            <img src="../assets/uploads/<?php echo $_SESSION['user']['photo']; ?>"
                                 class="user-image rounded-circle rounded-sm" alt="User Image">
                            <span class="hidden-xs"><?php echo 'Admin'; ?></span>
                        </a>
                        <div class="dropdown-menu" style="padding: 10px;">
                            <!-- <div class="dropdown-item"> -->
                            <a class="dropdown-item btn btn-default btn-sm btn-block" href="profile-edit.php">Edit
                                Profile</a>
                            <!-- </div> -->
                            <!-- <div class="dropdown-item"> -->
                            <a class="dropdown-item btn btn-default btn-sm btn-block" href="logout.php">Log out</a>
                            <!-- </div> -->
                        </div>
                    </li>
                </ul>
            </div>

        </nav>
    </header>

    <?php $cur_page = substr($_SERVER["SCRIPT_NAME"], strrpos($_SERVER["SCRIPT_NAME"], "/") + 1); ?>

    <aside class="main-sidebar">
        <section class="sidebar">

            <ul class="sidebar-menu">

                <li class="treeview <?php if ($cur_page == 'index.php') {
                    echo 'active';
                } ?>">
                    <a href="index.php">
                        <i class="fa fa-hand-o-right"></i> <span>Dashboard</span>
                    </a>
                </li>


                <li class="treeview <?php if (($cur_page == 'settings.php')) {
                    echo 'active';
                } ?>">
                    <a href="settings.php">
                        <i class="fa fa-hand-o-right"></i> <span>Settings</span>
                    </a>
                </li>


                <li class="treeview <?php if (($cur_page == 'page-add.php') || ($cur_page == 'page.php') || ($cur_page == 'page-edit.php')) {
                    echo 'active';
                } ?>">
                    <a href="page.php">
                        <i class="fa fa-hand-o-right"></i> <span>Page</span>
                    </a>
                </li>


                <li class="treeview <?php if (($cur_page == 'job-category.php') || ($cur_page == 'job-category-add.php') || ($cur_page == 'job-category-edit.php') || ($cur_page == 'company.php') || ($cur_page == 'company-add.php') || ($cur_page == 'company-edit.php')) {
                    echo 'active';
                } ?>">
                    <a href="#">
                        <i class="fa fa-hand-o-right"></i>
                        <span>Job Section</span>
                        <span class="pull-right-container">
								<i class="fa fa-angle-left pull-right"></i>
							</span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="job-category.php"><i class="fa fa-circle-o"></i> Job Category</a></li>
                        <li><a href="company.php"><i class="fa fa-circle-o"></i> Company</a></li>
                    </ul>
                </li>


                <li class="treeview <?php if (($cur_page == 'category-add.php') || ($cur_page == 'category.php') || ($cur_page == 'category-edit.php') || ($cur_page == 'news-add.php') || ($cur_page == 'news.php') || ($cur_page == 'news-edit.php') || ($cur_page == 'comment.php')) {
                    echo 'active';
                } ?>">
                    <a href="#">
                        <i class="fa fa-hand-o-right"></i>
                        <span>News Section</span>
                        <span class="pull-right-container">
								<i class="fa fa-angle-left pull-right"></i>
							</span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="category.php"><i class="fa fa-circle-o"></i> Category</a></li>
                        <li><a href="news.php"><i class="fa fa-circle-o"></i> News</a></li>
                        <li><a href="comment.php"><i class="fa fa-circle-o"></i> Comment</a></li>
                    </ul>
                </li>


                <li class="treeview <?php if (($cur_page == 'testimonial-add.php') || ($cur_page == 'testimonial.php') || ($cur_page == 'testimonial-edit.php')) {
                    echo 'active';
                } ?>">
                    <a href="testimonial.php">
                        <i class="fa fa-hand-o-right"></i> <span>Testimonial Section</span>
                    </a>
                </li>


                <li class="treeview <?php if (($cur_page == 'service-add.php') || ($cur_page == 'service.php') || ($cur_page == 'service-edit.php')) {
                    echo 'active';
                } ?>">
                    <a href="service.php">
                        <i class="fa fa-hand-o-right"></i> <span>Service/Product Section</span>
                    </a>
                </li>

                <li class="treeview <?php if (($cur_page == 'partner-add.php') || ($cur_page == 'partner.php') || ($cur_page == 'partner-edit.php')) {
                    echo 'active';
                } ?>">
                    <a href="partner.php">
                        <i class="fa fa-hand-o-right"></i> <span>Partners/Advertisers</span>
                    </a>
                </li>


                <li class="treeview <?php if (($cur_page == 'faq-category-add.php') || ($cur_page == 'faq-category.php') || ($cur_page == 'faq-category-edit.php') || ($cur_page == 'faq-add.php') || ($cur_page == 'faq.php') || ($cur_page == 'faq-edit.php')) {
                    echo 'active';
                } ?>">
                    <a href="#">
                        <i class="fa fa-hand-o-right"></i>
                        <span>FAQ Section</span>
                        <span class="pull-right-container">
								<i class="fa fa-angle-left pull-right"></i>
							</span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="faq-category.php"><i class="fa fa-circle-o"></i> FAQ Category</a></li>
                        <li><a href="faq.php"><i class="fa fa-circle-o"></i> FAQ</a></li>
                    </ul>
                </li>

                <li class="treeview <?php if (($cur_page == 'offer-category-add.php') || ($cur_page == 'offer-category.php') || ($cur_page == 'offer-category-edit.php')) {
                    echo 'active';
                } ?>">
                    <a href="offer-category.php">
                        <i class="fa fa-hand-o-right"></i> <span>Offer Category</span>
                    </a>
                </li>

                <li class="treeview <?php if (in_array($cur_page, ['course-knowledge-area-add.php', 'course-knowledge-area.php', 'course-knowledge-area-edit.php', 'course-specialization-add.php', 'course-specialization.php', 'course-specialization-edit.php',])) {
                    echo 'active';
                } ?>">
                    <a href="#">
                        <i class="fa fa-hand-o-right"></i>
                        <span>Course Section</span>
                        <span class="pull-right-container">
								<i class="fa fa-angle-left pull-right"></i>
							</span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="course-knowledge-area.php"><i class="fa fa-circle-o"></i> Knowledge Area</a></li>
                        <li><a href="course-specialization.php"><i class="fa fa-circle-o"></i> Specialization</a></li>
                        <li><a href="course-free.php"><i class="fa fa-circle-o"></i> Free Courses</a></li>
                    </ul>
                </li>


                <li class="treeview <?php if (($cur_page == 'advertisement-add.php') || ($cur_page == 'advertisement.php') || ($cur_page == 'advertisement-edit.php')) {
                    echo 'active';
                } ?>">
                    <a href="advertisement.php">
                        <i class="fa fa-hand-o-right"></i> <span>Advertisement</span>
                    </a>
                </li>

                <li class="treeview <?php if (($cur_page == 'file-add.php') || ($cur_page == 'file.php') || ($cur_page == 'file-edit.php')) {
                    echo 'active';
                } ?>">
                    <a href="file.php">
                        <i class="fa fa-hand-o-right"></i> <span>File Upload (Media)</span>
                    </a>
                </li>

                <li class="treeview <?php if (($cur_page == 'social-media.php')) {
                    echo 'active';
                } ?>">
                    <a href="social-media.php">
                        <i class="fa fa-hand-o-right"></i> <span>Social Media</span>
                    </a>
                </li>

                <li class="treeview <?php if (($cur_page == 'subscriber.php') || ($cur_page == 'subscriber-csv.php')) {
                    echo 'active';
                } ?>">
                    <a href="subscriber.php">
                        <i class="fa fa-hand-o-right"></i> <span>Subscriber</span>
                    </a>
                </li>

                <li class="treeview <?php if (in_array($cur_page, ['curriculum-vitae.php', 'user.php', 'user-edit.php', 'user-delete.php', 'segment.php', 'segment-add.php', 'segment-edit.php', 'segment-delete.php'])) {
                    echo 'active';
                } ?>">
                    <a href="#">
                        <i class="fa fa-hand-o-right"></i>
                        <span>User Section</span>
                        <span class="pull-right-container">
								<i class="fa fa-angle-left pull-right"></i>
							</span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="segment.php"><i class="fa fa-circle-o"></i> Segment</a></li>
                        <li><a href="deficiency.php"><i class="fa fa-circle-o"></i> Deficiency</a></li>
                        <li><a href="curriculum-vitae.php"><i class="fa fa-circle-o"></i> C.V.</a></li>
                        <li><a href="plans.php"><i class="fa fa-circle-o"></i> Plans</a></li>
                        <li><a href="user.php"><i class="fa fa-circle-o"></i> User</a></li>
                    </ul>
                </li>

            </ul>
        </section>
    </aside>

    <div class="content-wrapper">