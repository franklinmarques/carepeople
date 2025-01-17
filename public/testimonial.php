<?php require_once('header.php'); ?>

<?php
// Getting the detailed data of a page from page slug
$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute(array(5));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $page_name = $row['page_name'];
    $page_content = $row['page_content'];
    $banner = $row['banner'];
    $status = $row['status'];
}

// If a page is not active, redirect the user while direct URL press
if ($status == 'Inactive') {
    header('location: ' . BASE_URL);
    exit;
}
?>

    <div class="banner-slider"
         style="background-image: url(<?php echo BASE_URL; ?>assets/uploads/<?php echo $banner; ?>)">
        <div class="bg"></div>
        <div class="bannder-table">
            <div class="banner-text">
                <h1><?php echo $page_name; ?></h1>
            </div>
        </div>
    </div>

    <div class="testimonial-area testimonial-page">
        <div class="container">
            <div class="row">
                <div class="testimonial-gallery owl-carousel">
                    <?php
                    $statement = $pdo->prepare("SELECT * FROM tbl_testimonial");
                    $statement->execute();
                    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($result as $row) {
                        ?>
                        <div class="testimonial-item">
                            <div class="testimonial-photo"
                                 style="background-image: url(<?php echo BASE_URL; ?>assets/uploads/<?php echo $row['photo']; ?>)"></div>
                            <div class="testimonial-text">
                                <h2><?php echo $row['name']; ?></h2>
                                <h3><?php echo $row['designation'] . '(' . $row['company'] . ')'; ?></h3>
                                <div class="testimonial-pra">
                                    <p>
                                        <?php echo $row['comment']; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>