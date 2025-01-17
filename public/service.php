<?php require_once('header.php'); ?>

<?php
// Preventing the direct access of this page.
if (!isset($_REQUEST['id'])) {
    header('location: index.php');
    exit;
} else {
    // Check the page slug is valid or not.
    $statement = $pdo->prepare("SELECT * FROM tbl_service WHERE id=?");
    $statement->execute(array($_REQUEST['id']));
    $total = $statement->rowCount();
    if ($total == 0) {
        header('location: index.php');
        exit;
    }
}

// Getting the detailed data of a page from page slug
$statement = $pdo->prepare("SELECT * FROM tbl_service WHERE id=?");
$statement->execute(array($_REQUEST['id']));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $name = $row['name'];
    $des = $row['des'];
    $photo = $row['photo'];
}

$q = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=?");
$q->execute(array(1));
$res = $q->fetchAll();
foreach ($res as $row) {
    $banner = $row['banner_service'];
}
?>

    <!--Banner Start-->
    <div class="banner-slider"
         style="background-image: url(<?php echo BASE_URL; ?>assets/uploads/<?php echo $banner; ?>)">
        <div class="bg"></div>
        <div class="bannder-table">
            <div class="banner-text">
                <h1><?php echo $name; ?></h1>
            </div>
        </div>
    </div>
    <!--Banner End-->

    <div class="about-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <img src="<?php echo BASE_URL; ?>assets/uploads/<?php echo $photo; ?>"
                             alt="<?php echo $name; ?>" class="img-responsive" style="display: inline-block;">
                    </div>
                    <div class="about-text">
                        <?php echo $des; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>