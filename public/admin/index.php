<?php require_once('header.php'); ?>

    <section class="content-header">
        <h1>Dashboard</h1>
    </section>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_company");
$statement->execute();
$total_company = $statement->rowCount();

$statement = $pdo->prepare("SELECT * FROM tbl_job_category");
$statement->execute();
$total_job_category = $statement->rowCount();

$statement = $pdo->prepare("SELECT * FROM tbl_category");
$statement->execute();
$total_category = $statement->rowCount();

$statement = $pdo->prepare("SELECT * FROM tbl_news");
$statement->execute();
$total_news = $statement->rowCount();

$statement = $pdo->prepare("SELECT * FROM tbl_testimonial");
$statement->execute();
$total_testimonial = $statement->rowCount();

$statement = $pdo->prepare("SELECT * FROM tbl_subscriber");
$statement->execute();
$total_subscriber = $statement->rowCount();

$statement = $pdo->prepare("SELECT * FROM tbl_service");
$statement->execute();
$total_service = $statement->rowCount();

$statement = $pdo->prepare("SELECT * FROM tbl_partner");
$statement->execute();
$total_partner = $statement->rowCount();

$statement = $pdo->prepare("SELECT * FROM tbl_faq");
$statement->execute();
$total_faq = $statement->rowCount();

?>

    <section class="content">

        <div class="row">
            <div class="col col-sm-6 col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-aqua"><i class="fa fa-hand-o-right"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Company</span>
                        <span class="info-box-number"><?php echo $total_company; ?></span>
                    </div>
                </div>
            </div>
            <div class="col col-sm-6 col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-aqua"><i class="fa fa-hand-o-right"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Job Categories</span>
                        <span class="info-box-number"><?php echo $total_job_category; ?></span>
                    </div>
                </div>
            </div>

            <div class="col col-sm-6 col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-aqua"><i class="fa fa-hand-o-right"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Subscribers</span>
                        <span class="info-box-number"><?php echo $total_subscriber; ?></span>
                    </div>
                </div>
            </div>


            <div class="col col-sm-6 col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-green"><i class="fa fa-hand-o-right"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total News Categories</span>
                        <span class="info-box-number"><?php echo $total_category; ?></span>
                    </div>
                </div>
            </div>


            <div class="col col-sm-6 col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-green"><i class="fa fa-hand-o-right"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total News</span>
                        <span class="info-box-number"><?php echo $total_news; ?></span>
                    </div>
                </div>
            </div>


            <div class="col col-sm-6 col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-green"><i class="fa fa-hand-o-right"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Testimonials</span>
                        <span class="info-box-number"><?php echo $total_testimonial; ?></span>
                    </div>
                </div>
            </div>

            <div class="col col-sm-6 col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-red"><i class="fa fa-hand-o-right"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Services</span>
                        <span class="info-box-number"><?php echo $total_service; ?></span>
                    </div>
                </div>
            </div>

            <div class="col col-sm-6 col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-red"><i class="fa fa-hand-o-right"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Partners</span>
                        <span class="info-box-number"><?php echo $total_partner; ?></span>
                    </div>
                </div>
            </div>

            <div class="col col-sm-6 col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-red"><i class="fa fa-hand-o-right"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total FAQs</span>
                        <span class="info-box-number"><?php echo $total_faq; ?></span>
                    </div>
                </div>
            </div>

        </div>

    </section>

<?php require_once('footer.php'); ?>