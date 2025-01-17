<?php require_once('header.php'); ?>

<?php
// Getting the detailed data of a page from page slug
$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute(array(3));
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

    <div class="faq-area bg-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">


                    <?php
                    $i = 0;
                    $j = 0;
                    $statement = $pdo->prepare("SELECT * FROM tbl_faq_category ORDER BY faq_category_id ASC");
                    $statement->execute();
                    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($result as $row) {
                        $i++;
                        ?>
                        <div class="accordion-item">
                            <h3><?php echo $row['faq_category_name']; ?></h3>
                            <dl class="faq-accordion">

                                <?php
                                $statement1 = $pdo->prepare("SELECT * FROM tbl_faq WHERE faq_category_id=?");
                                $statement1->execute(array($row['faq_category_id']));
                                $result1 = $statement1->fetchAll(PDO::FETCH_ASSOC);
                                foreach ($result1 as $row1) {
                                    $j++;
                                    ?>
                                    <dt class="<?php if ($j == 1) {
                                        echo 'open';
                                    } ?>"><?php echo $row1['faq_title']; ?></dt>
                                    <dd>
                                        <?php echo $row1['faq_content']; ?>
                                    </dd>
                                    <?php
                                }
                                ?>
                            </dl>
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